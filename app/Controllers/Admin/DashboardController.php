<?php
/**
 * DashboardController.php - Panel de administración principal
 *
 * @package ProjectCiro\Controllers\Admin
 */

require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../model/ArticleClass.php';

require_once __DIR__ . '/../../../model/AdminDashboardModel.php';
class DashboardController {
    public function index(): void {
        $dashboard = new AdminDashboardModel();
        // Estadísticas
        $stats = $dashboard->getStats();

        // Últimos usuarios
        $recentUsers = $dashboard->getRecentUsers();

        // Capturamos el contenido del panel para insertarlo una sola vez en la plantilla común.
        ob_start();
        require_once __DIR__ . '/../../../view/admin/AdminDashboard.php';
        $adminContent = ob_get_clean();
        require_once __DIR__ . '/../../../view/admin/AdminLayout.php';
    }
}
