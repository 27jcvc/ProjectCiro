<?php

function emailUsedByAnotherAccount(string $email, int $userId): bool
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT id FROM usuaris WHERE email = :email AND id != :id");
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    return (bool) $stmt->fetch();
}

function updateClientProfile(string $nom, string $email, int $userId): void
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("UPDATE usuaris SET nom = :nom, email = :email WHERE id = :id");
    $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
}

function clientPasswordHash(int $userId): string
{
    $pdo = Database::getConnection();
    $stmtPwd = $pdo->prepare('SELECT password FROM usuaris WHERE id = :id');
    $stmtPwd->bindValue(':id', $userId, PDO::PARAM_INT);
    $stmtPwd->execute();
    $currentHash = $stmtPwd->fetchColumn();
    return (string) $currentHash;
}

function updateClientPassword(string $newHash, int $userId): bool
{
    $pdo = Database::getConnection();
    if (!$pdo) return false;

    // La contraseña y los recordatorios deben cambiar juntos, incluso si falla un borrado.
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE usuaris SET password = :pass WHERE id = :id');
        $stmt->execute([':pass' => $newHash, ':id' => $userId]);
        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }
        $pdo->prepare('DELETE FROM remember_tokens WHERE user_id = :id')->execute([':id' => $userId]);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = :id')->execute([':id' => $userId]);
        return $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

function deleteClientAccount(int $userId): void
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("DELETE FROM usuaris WHERE id = :id");
    $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
}
