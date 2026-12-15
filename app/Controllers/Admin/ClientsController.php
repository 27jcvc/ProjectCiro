<?php
require_once __DIR__ . '/../../../model/AdminClientsModel.php';
/**
 * ClientsController.php - Gestión de clientes (admin)
 *
 * @package ProjectCiro\Controllers\Admin
 */

require_once __DIR__ . '/../../../model/UserModel.php';

class ClientsController {
    public function index(): void {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        [$users, $total] = listAdminClients($page, $perPage, $search);

        $totalPages = max(1, (int)ceil($total / $perPage));

        \App\Helpers\View::render('admin/AdminClients', compact(
            'users', 'total', 'page', 'totalPages', 'search'
        ));
    }

    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin&admin_page=clients');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?action=admin&admin_page=clients');
            exit;
        }

        deleteClient($id);

        header('Location: index.php?action=admin&admin_page=clients');
        exit;
    }
}
