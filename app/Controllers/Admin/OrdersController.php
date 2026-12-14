<?php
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
        
        $where = "WHERE 1=1";
        $params = [];
        
        if ($status !== '') {
            $where .= " AND estat = :status";
            $params[':status'] = $status;
        }
        
        if ($search !== '') {
            $where .= " AND (id = :search_id OR usuari_email LIKE :search_email)";
            $params[':search_id'] = is_numeric($search) ? (int)$search : 0;
            $params[':search_email'] = "%{$search}%";
        }
        
        $pdo = Database::getConnection();
        $total = 0;
        $orders = [];
        
        if ($pdo) {
            $tableExists = $pdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn();
            
            if ($tableExists) {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos {$where}");
                foreach ($params as $k => $v) $stmt->bindValue($k, $v);
                $stmt->execute();
                $total = (int)$stmt->fetchColumn();
    
                $offset = ($page - 1) * 20;
                $stmt = $pdo->prepare("SELECT * FROM pedidos {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
                foreach ($params as $k => $v) $stmt->bindValue($k, $v);
                $stmt->bindValue(':limit', 20, PDO::PARAM_INT);
                $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
                $stmt->execute();
                $orders = $stmt->fetchAll();
            }
        }
        
        $totalPages = max(1, (int)ceil($total / 20));
        $statuses = ['pendent', 'confirmat', 'enviat', 'entregat', 'cancel·lat'];
        
        // FIX: view/admin/OrdersList.php no existe; la vista real es AdminOrders.php (antes el require lanzaba un fatal error).
        require_once __DIR__ . '/../../../view/admin/AdminOrders.php';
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
        
        $pdo = Database::getConnection();
        if ($pdo) {
            $stmt = $pdo->prepare("UPDATE pedidos SET estat = :status WHERE id = :id");
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        }
        
        header('Location: index.php?action=admin&admin_page=orders');
        exit;
    }
}