<?php
// Recoge página, estado y búsqueda para consultar pedidos. El modelo devuelve las filas y el total necesario para calcular la paginación.
// Carga las consultas para los pedidos de la tienda y sus filtros. require_once evita repetir la
// carga.
require_once __DIR__ . '/../../../model/AdminOrdersModel.php';
/**
 * OrdersController.php - Gestión de pedidos (admin)
 *
 * @package ProjectCiro\Controllers\Admin
 */

class OrdersController {
    /**
     * Prepara la vista de pedidos con los filtros actuales.
     *
     * @return void No devuelve ningún valor.
     */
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

    /**
     * Procesa el cambio de estado de un pedido.
     *
     * @return void No devuelve ningún valor.
     */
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
