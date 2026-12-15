<?php
// Prepara el resumen de la tienda al entrar en administración. AdminDashboard.php presenta los resultados dentro de AdminLayout.
/**
 * DashboardController.php - Panel de administración principal
 *
 * @package ProjectCiro\Controllers\Admin
 */

// Carga las consultas para las cuentas, las credenciales y los accesos persistentes. require_once
// evita repetir la carga.
require_once __DIR__ . '/../../../model/UserModel.php';
// Carga las consultas para la lectura y escritura de artículos por ID.
require_once __DIR__ . '/../../../model/ArticleModel.php';

// Carga las consultas para las cifras del panel y los últimos usuarios.
require_once __DIR__ . '/../../../model/AdminDashboardModel.php';
class DashboardController {
    /**
     * Carga las estadísticas y muestra el panel de administración.
     *
     * @return void No devuelve ningún valor.
     */
    public function index(): void {
        $dashboard = new AdminDashboardModel();
        // Estadísticas
        $stats = $dashboard->getStats();

        // Últimos usuarios
        $recentUsers = $dashboard->getRecentUsers();

        $adminContent = \App\Helpers\View::capture('admin/AdminDashboard', compact('stats', 'recentUsers'));
        \App\Helpers\View::render('admin/AdminLayout', compact('adminContent'));
    }
}
