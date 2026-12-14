<?php
/**
 * UserModel.php - Modelo de usuarios con prepared statements seguros
 * 
 * Proporciona funciones para autenticación, registro, gestión de sesiones
 * y funcionalidad "Recordar-me" (remember-me) usando tokens persistentes.
 * 
 * Todas las consultas usan bindParam() o bindValue() explícitamente
 * para evitar inyección SQL.
 * 
 * @package ProjectCiro\Model
 * @author Ciro Team
 * @version 1.0
 */

require_once __DIR__ . '/../config/Database.php';

/**
 * Verifica las credenciales de un usuario (email + password)
 * 
 * @param string $email Email del usuario
 * @param string $password Contraseña en texto plano
 * @return array|false Datos del usuario si credenciales válidas, false si no
 * @throws PDOException Si hay error de base de datos
 */
function verifyUserCredentials(string $email, string $password): array|false
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // Consulta preparada con placeholder nombrado
    $stmt = $connexio->prepare(
        'SELECT id, nom, email, password, rol FROM usuaris WHERE email = :email'
    );

    // bindValue: vincula el VALOR actual de $email (evaluación inmediata)
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);

    // Ejecutar consulta
    $stmt->execute();

    // Obtener usuario (fetch devuelve false si no hay resultados)
    $user = $stmt->fetch();

    Database::close($connexio);

    // Verificar password con password_verify()
    if ($user && password_verify($password, $user['password'])) {
        // No devolver el hash de la contraseña
        unset($user['password']);
        return $user;
    }

    return false;
}

/**
 * Obtiene el hash de contraseña de un usuario por email
 * 
 * @param string $email Email del usuario
 * @return string|false Hash de la contraseña o false si no existe
 */
function getUserHash(string $email): string|false
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // Consulta preparada
    $stmt = $connexio->prepare(
        'SELECT password FROM usuaris WHERE email = :email'
    );

    // bindParam: vincula la VARIABLE $email por referencia
    // (útil si $email cambia antes de execute(), aquí equivaldría a bindValue)
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);

    $stmt->execute();

    $hash = $stmt->fetchColumn();

    Database::close($connexio);

    // fetchColumn devuelve false si no hay fila, o el valor de la columna
    return $hash !== false ? $hash : false;
}

/**
 * Registra un nuevo usuario
 * 
 * @param string $nom Nombre
 * @param string $email Email
 * @param string $password Contraseña en texto plano (se hashea aquí)
 * @param string $rol Rol (por defecto 'user')
 * @return int|false ID del usuario insertado o false si falla
 */
function registerUser(string $nom, string $email, string $password, string $rol = 'user'): int|false
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // Hashear contraseña antes de guardar
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Consulta preparada para INSERT
    $stmt = $connexio->prepare(
        'INSERT INTO usuaris (nom, email, password, rol) VALUES (:nom, :email, :password, :rol)'
    );

    // bindParam para cada parámetro
    $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':password', $passwordHash, PDO::PARAM_STR);
    $stmt->bindParam(':rol', $rol, PDO::PARAM_STR);

    $result = $stmt->execute();

    $lastId = $result ? (int) $connexio->lastInsertId() : false;

    Database::close($connexio);

    return $lastId;
}

/**
 * Verifica si un email ya existe en la base de datos
 * 
 * @param string $email
 * @return bool
 */
function emailExists(string $email): bool
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    $stmt = $connexio->prepare(
        'SELECT 1 FROM usuaris WHERE email = :email LIMIT 1'
    );

    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $exists = $stmt->fetchColumn() !== false;

    Database::close($connexio);

    return $exists;
}

/**
 * Obtiene usuario por ID (para remember-me / sesión)
 * 
 * @param int $userId
 * @return array|false
 */
function getUserById(int $userId): array|false
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // FIX: la consulta no traía created_at y la vista de ajustes del cliente lo usa para "Membre des de", generando "Undefined array key" y fecha 1970. Se añade la columna (no sensible).
    $stmt = $connexio->prepare(
        'SELECT id, nom, email, rol, created_at FROM usuaris WHERE id = :id'
    );

    $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();

    $user = $stmt->fetch();

    Database::close($connexio);

    return $user !== false ? $user : false;
}

/**
 * Guarda/actualiza token de remember-me para un usuario
 * 
 * @param int $userId
 * @param string $selector Selector único (público)
 * @param string $validatorHash Hash del validator (privado)
 * @param int $expires Timestamp de expiración
 * @return bool
 */
function saveRememberToken(int $userId, string $selector, string $validatorHash, int $expires): bool
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // INSERT ... ON DUPLICATE KEY UPDATE (requiere UNIQUE KEY en selector)
    $stmt = $connexio->prepare(
        'INSERT INTO remember_tokens (selector, user_id, validator_hash, expires) 
         VALUES (:selector, :user_id, :validator_hash, :expires)
         ON DUPLICATE KEY UPDATE validator_hash = :validator_hash2, expires = :expires2'
    );

    $stmt->bindParam(':selector', $selector, PDO::PARAM_STR);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':validator_hash', $validatorHash, PDO::PARAM_STR);
    $stmt->bindParam(':expires', $expires, PDO::PARAM_INT);
    // Para ON DUPLICATE KEY necesitamos repetir los parámetros
    $stmt->bindParam(':validator_hash2', $validatorHash, PDO::PARAM_STR);
    $stmt->bindParam(':expires2', $expires, PDO::PARAM_INT);

    $result = $stmt->execute();

    Database::close($connexio);

    return $result;
}

/**
 * Busca token remember-me por selector
 * 
 * @param string $selector
 * @return array|false
 */
function findRememberToken(string $selector): array|false
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    $stmt = $connexio->prepare(
        'SELECT selector, user_id, validator_hash, expires 
         FROM remember_tokens 
         WHERE selector = :selector AND expires > :now'
    );

    $now = time();
    $stmt->bindParam(':selector', $selector, PDO::PARAM_STR);
    $stmt->bindParam(':now', $now, PDO::PARAM_INT);

    $stmt->execute();

    $token = $stmt->fetch();

    Database::close($connexio);

    return $token !== false ? $token : false;
}

/**
 * Elimina token remember-me (logout)
 * 
 * @param string $selector
 * @return bool
 */
function deleteRememberToken(string $selector): bool
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    $stmt = $connexio->prepare(
        'DELETE FROM remember_tokens WHERE selector = :selector'
    );

    $stmt->bindValue(':selector', $selector, PDO::PARAM_STR);
    $result = $stmt->execute();

    Database::close($connexio);

    return $result;
}

/**
 * Limpia tokens remember-me expirados
 * 
 * @return int Número de tokens eliminados
 */
function cleanupExpiredRememberTokens(): int
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return 0;
    }

    $stmt = $connexio->prepare(
        'DELETE FROM remember_tokens WHERE expires < :now'
    );

    $now = time();
    $stmt->bindParam(':now', $now, PDO::PARAM_INT);
    $stmt->execute();

    $count = $stmt->rowCount();

    Database::close($connexio);

    return $count;
}

/**
 * Crea token de recuperación de contraseña
 * 
 * @param string $email Email del usuario
 * @return string|false Token generado o false si no existe el email
 */
function createPasswordResetToken(string $email): string|false
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // Verificar que el usuario existe
    $stmt = $connexio->prepare('SELECT id FROM usuaris WHERE email = :email');
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch();

    if (!$user) {
        Database::close($connexio);
        return false;
    }

    // Generar token seguro (32 bytes = 64 chars hex)
    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $expires = time() + 3600; // 1 hora

    // FIX: usuaris no tiene las columnas reset_token/reset_token_expiry, por lo que el UPDATE lanzaba PDOException ("Unknown column"). El token se guarda en la tabla password_resets.
    $stmt = $connexio->prepare('DELETE FROM password_resets WHERE user_id = :id');
    $stmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
    $stmt->execute();

    $stmt = $connexio->prepare(
        'INSERT INTO password_resets (token_hash, user_id, expires) VALUES (:token, :id, :expires)'
    );
    $stmt->bindParam(':token', $tokenHash, PDO::PARAM_STR);
    $stmt->bindParam(':id', $user['id'], PDO::PARAM_INT);
    $stmt->bindParam(':expires', $expires, PDO::PARAM_INT);
    $stmt->execute();

    Database::close($connexio);

    return $token; // Devolver token en texto plano (solo se muestra una vez al usuario)
}

/**
 * Verifica token de recuperación de contraseña
 * 
 * @param string $token Token en texto plano
 * @return array|false Datos del usuario si token válido
 */
function verifyPasswordResetToken(string $token): array|false
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    $tokenHash = hash('sha256', $token);
    $now = time();

    // FIX: se consultaban columnas inexistentes en usuaris; ahora el token se valida contra password_resets.
    // FIX: tampoco se devolvía "rol", así que al restablecer la contraseña un admin quedaba como usuario normal en la sesión.
    $stmt = $connexio->prepare(
        'SELECT u.id, u.nom, u.email, u.rol
         FROM usuaris u
         INNER JOIN password_resets pr ON pr.user_id = u.id
         WHERE pr.token_hash = :token AND pr.expires > :now'
    );
    $stmt->bindParam(':token', $tokenHash, PDO::PARAM_STR);
    $stmt->bindParam(':now', $now, PDO::PARAM_INT);
    $stmt->execute();

    $user = $stmt->fetch();

    Database::close($connexio);

    return $user !== false ? $user : false;
}

/**
 * Actualiza contraseña y limpia token de recuperación
 * 
 * @param int $userId
 * @param string $newPassword Nueva contraseña en texto plano
 * @return bool
 */
function resetUserPassword(int $userId, string $newPassword): bool
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

    // FIX: el UPDATE tocaba columnas inexistentes; ahora solo se actualiza la contraseña y se borra el token de password_resets.
    $stmt = $connexio->prepare('UPDATE usuaris SET password = :password WHERE id = :id');
    $stmt->bindParam(':password', $passwordHash, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $result = $stmt->execute();

    $stmt = $connexio->prepare('DELETE FROM password_resets WHERE user_id = :id');
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();

    Database::close($connexio);

    return $result;
}