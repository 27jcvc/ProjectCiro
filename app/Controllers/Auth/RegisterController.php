<?php
/**
 * RegisterController.php - Controlador de registro de usuarios
 * 
 * Implementa:
 * - Validación de datos de entrada
 * - Prepared statements con bindParam para INSERT
 * - Verificación de email único
 * - Hash de contraseña con password_hash()
 * - Auto-login tras registro (opcional)
 * - Redirección post-registro (PRG pattern)
 */

// Procesar TODO antes de cualquier output
require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../view/Utils.php';

// Si s'arriba des del modal de preferits, tornar a la botiga després del registre.
if (($_GET['redirect'] ?? '') === 'shop') {
    $_SESSION['redirect_after_register'] = 'index.php?action=shop';
}

// ============================================================
// PROCESAR FORMULARIO REGISTRO (POST)
// ============================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validamos el formulario antes de crear la cuenta.
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        $registerErrors = ['La sessió ha caducat. Torna-ho a provar.'];
        $registerData = ['nom' => '', 'email' => ''];
    } else {
    $nom = trim($_POST["nom"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirmPassword = $_POST["confirm_password"] ?? '';
    
    $errors = [];
    
    // Validaciones
    if ($nom === '' || strlen($nom) < 2) {
        $errors[] = "El nom ha de tenir almenys 2 caràcters.";
    } elseif (strlen($nom) > 100) {
        $errors[] = "El nom és massa llarg (màxim 100 caràcters).";
    }
    
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email no vàlid.";
    } elseif (strlen($email) > 255) {
        $errors[] = "Email massa llarg.";
    }
    
    if ($password === '' || strlen($password) < 8) {
        $errors[] = "La contrasenya ha de tenir almenys 8 caràcters.";
    } elseif (strlen($password) > 72) {
        $errors[] = "La contrasenya és massa llarga (màxim 72 caràcters).";
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = "Les contrasenyes no coincideixen.";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "La contrasenya ha de contenir almenys una majúscula.";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "La contrasenya ha de contenir almenys una minúscula.";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "La contrasenya ha de contenir almenys un número.";
    }
    
    if (empty($errors) && emailExists($email)) {
        $errors[] = "Aquest email ja està registrat.";
    }
    
    if (!empty($errors)) {
        $registerErrors = $errors;
        $registerData = [
            'nom' => htmlspecialchars($nom),
            'email' => htmlspecialchars($email),
        ];
    } else {
        // REGISTRAR USUARIO (usa prepared statements con bindParam)
        $userId = registerUser($nom, $email, $password, 'user');
        
        if ($userId === false) {
            $registerErrors = ["Error en registrar l'usuari. Torneu a provar."];
            $registerData = [
                'nom' => htmlspecialchars($nom),
                'email' => htmlspecialchars($email),
            ];
        } else {
            // REGISTRO EXITOSO - Auto-login
            session_regenerate_id(true);
            
            unset($_SESSION['loginTries']);
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_nom'] = $nom;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_rol'] = 'user';
            $_SESSION['login_time'] = time();
            $_SESSION['last_activity'] = time();
            \App\Services\RememberMe::issue($userId);

            $redirectUrl = $_SESSION['redirect_after_register'] ?? 'index.php?action=shop';
            unset($_SESSION['redirect_after_register']);

            header('Location: ' . $redirectUrl);
            exit;
        }
    }
    }
}

// MOSTRAR FORMULARIO REGISTRO (GET)
$registerErrors = $registerErrors ?? [];
$registerData = $registerData ?? ['nom' => '', 'email' => ''];

require_once __DIR__ . '/../../../view/register/RegisterView.php';
