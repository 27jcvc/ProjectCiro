<?php
/**
 * DashboardController.php - Panel de administración principal
 *
 * @package ProjectCiro\Controllers\Admin
 */

require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../model/ArticleModel.php';

require_once __DIR__ . '/../../../model/AdminDashboardModel.php';
class DashboardController {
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
