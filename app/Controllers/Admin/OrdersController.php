<?php
require_once __DIR__ . '/../../../model/AdminOrdersModel.php';
/**
 * OrdersController.php - Gestión de pedidos (admin)
 *
 * @package ProjectCiro\Controllers\Admin
 */

class OrdersController {
    public function index(): void {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $status = $_GET['status'] ?? '';
        $search = trim($_GET['search'] ?? '');

        [$orders, $total] = listAdminOrders($page, $perPage, $search, $status);

        $totalPages = max(1, (int)ceil($total / $perPage));
        $statuses = ['pendent', 'confirmat', 'enviat', 'entregat', 'cancel·lat'];

        \App\Helpers\View::render('admin/AdminOrders', compact(
            'orders', 'total', 'page', 'totalPages', 'search', 'statuses', 'status'
        ));
    }

    public function updateStatus(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin&admin_page=orders');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        $validStatuses = ['pendent', 'confirmat', 'enviat', 'entregat', 'cancel·lat'];
        if ($id <= 0 || !in_array($status, $validStatuses)) {
            header('Location: index.php?action=admin&admin_page=orders');
            exit;
        }

        updateOrderStatus($id, $status);

        header('Location: index.php?action=admin&admin_page=orders');
        exit;
    }
}
