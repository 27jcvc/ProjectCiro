<?php
// Gestiona los datos y la seguridad de la cuenta. Las preferencias de compra se procesan por separado en PreferencesController.
// Separa las operaciones de perfil, cambio de contraseña y baja. La cuenta procede de la sesión.

// Carga las consultas para el perfil y los datos de la cuenta. require_once evita repetir la carga.
require_once __DIR__ . '/../../../model/AccountModel.php';
$userId = (int) $_SESSION['user_id'];
$action = $_GET['settings_action'] ?? 'profile';


$user = clientProfile($userId);
if (!in_array($action, ['profile', 'password', 'delete_account'], true)) renderSiteError(404);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'profile') {
        $errors = [];
        foreach (['nom', 'email', 'telefon'] as $field) {
            if (isset($_POST[$field]) && is_string($_POST[$field])) {
                $user[$field] = trim($_POST[$field]);
            }
        }
        $phone = $user['telefon'] ?? '';
        if ($user['nom'] === '' || mb_strlen($user['nom']) > 100) {
            $errors[] = 'Escriu un nom de fins a 100 caràcters.';
        }
        if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El correu electrònic no és vàlid.';
        } elseif (emailUsedByAnotherAccount($user['email'], $userId)) {
            $errors[] = 'Aquest correu ja està registrat.';
        }
        if ($phone !== '' && (strlen($phone) > 20 || !preg_match('/^\+?[0-9 ()-]+$/D', $phone)
            || !preg_match('/^[0-9]{7,15}$/D', preg_replace('/\D/', '', $phone)))) {
            $errors[] = 'Escriu un telèfon de 7 a 15 dígits, amb el prefix internacional si cal.';
        }
        if (!$errors) {
            updateClientProfile($user['nom'], $user['email'], $userId, $phone);
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['client_flash'] = ['type'=>'success', 'message'=>'Perfil actualitzat correctament.'];
            header('Location: index.php?action=client&client_page=settings&settings_action=profile', true, 303);
            exit;
        }
    } elseif ($action === 'password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // El perfil omite la contraseña. Solo pedimos su hash cuando el usuario quiere cambiarla.
        $currentHash = clientPasswordHash($userId);

        if (!$currentHash || !is_string($currentPassword) || !password_verify($currentPassword, $currentHash)) {
            $errors[] = 'La contrasenya actual és incorrecta.';
        } elseif (!is_string($newPassword) || mb_strlen($newPassword) < 8
            || !preg_match('/[A-Z]/', $newPassword) || !preg_match('/[a-z]/', $newPassword)
            || !preg_match('/[0-9]/', $newPassword)) {
            $errors[] = 'Utilitza almenys 8 caràcters amb una majúscula, una minúscula i un número.';
        } elseif (strlen($newPassword) > 72 || str_contains($newPassword, "\0")) {
            $errors[] = 'La contrasenya és massa llarga o conté caràcters no admesos.';
        } elseif ($newPassword !== $confirmPassword) {
            $errors[] = 'Les noves contrasenyes no coincideixen.';
        } elseif (password_verify($newPassword, $currentHash)) {
            $errors[] = 'Tria una contrasenya diferent de l’actual.';
        } elseif (updateClientPassword(password_hash($newPassword, PASSWORD_DEFAULT), $userId, expectedHash: $currentHash)) {
            \App\Services\RememberMe::clearCookie();
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['client_flash'] = ['type' => 'success', 'message' => 'Contrasenya actualitzada correctament.'];
            header('Location: index.php?action=client&client_page=settings&settings_action=password', true, 303);
            exit;
        } else {
            $errors[] = 'No s’ha pogut actualitzar la contrasenya. Torna-ho a provar.';
        }
    } elseif ($action === 'delete_account') {
        $confirm = $_POST['confirm_delete'] ?? '';
        if ($confirm === 'ELIMINAR') {
            // Eliminar usuari (cascade eliminarà tokens, adreces, etc.)
            deleteClientAccount($userId);

            // Tancar sessió
            session_destroy();
            header('Location: index.php?action=home');
            exit;
        } else {
            $errors[] = 'Has d\'escriure "ELIMINAR" per confirmar';
        }
    }
}

return compact('action', 'user') + ['errors' => $errors ?? null];
