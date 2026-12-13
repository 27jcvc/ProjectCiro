<?php
/**
 * AuthController.php - Controlador principal de autenticación
 * 
 * @package ProjectCiro\Controllers\Auth
 */

require_once __DIR__ . '/../../../model/UserModel.php';

class AuthController {
    public function login(): void {
        require_once __DIR__ . '/../../../controller/LoginController.php';
    }
    
    public function register(): void {
        require_once __DIR__ . '/../../../controller/RegisterController.php';
    }
    
    public function logout(): void {
        require_once __DIR__ . '/../../../controller/LogoutController.php';
    }
    
    public function forgotPassword(): void {
        require_once __DIR__ . '/../../../controller/ForgotPasswordController.php';
    }
}