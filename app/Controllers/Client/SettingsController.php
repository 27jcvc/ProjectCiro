<?php

require_once __DIR__ . '/../../../model/AccountModel.php';
$userId = (int) $_SESSION['user_id'];
$action = $_GET['settings_action'] ?? 'profile';


$user = getUserById($userId);

// Processar formularis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'profile') {
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nom && $email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Verificar si l'email ja existeix (excloent l'usuari actual)
            $emailTaken = emailUsedByAnotherAccount($email, $userId);

            if (!$emailTaken) {
                updateClientProfile($nom, $email, $userId);

                $user['nom'] = $_SESSION['user_nom'] = $nom;
                $user['email'] = $_SESSION['user_email'] = $email;
                $success = 'Perfil actualitzat correctament';
            } else {
                $errors[] = 'Aquest email ja està registrat';
            }
        }
    } elseif ($action === 'password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // El perfil omite la contraseña. Solo pedimos su hash cuando el usuario quiere cambiarla.
        $currentHash = clientPasswordHash($userId);

        if ($currentHash && password_verify($currentPassword, $currentHash)) {
            if (strlen($newPassword) >= 8) {
                if ($newPassword === $confirmPassword) {
                    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    if (updateClientPassword($newHash, $userId)) {
                        \App\Services\RememberMe::clearCookie();
                        $success = 'Contrasenya actualitzada correctament';
                    } else {
                        $errors[] = 'No s’ha pogut actualitzar la contrasenya.';
                    }
                } else {
                    $errors[] = 'Les noves contrasenyes no coincideixen';
                }
            } else {
                $errors[] = 'La nova contrasenya ha de tenir almenys 8 caràcters';
            }
        } else {
            $errors[] = 'La contrasenya actual és incorrecta';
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
