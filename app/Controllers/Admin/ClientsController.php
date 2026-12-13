<?php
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
        
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = "WHERE nom LIKE :search OR email LIKE :search";
            $params[':search'] = "%{$search}%";
        }
        
        $pdo = Database::getConnection();
        $total = 0;
        $users = [];
        
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuaris {$where}");
            foreach ($params as $k => $v) $stmt->bindValue($k, $v);
            $stmt->execute();
            $total = (int)$stmt->fetchColumn();
            
            $offset = ($page - 1) * $perPage;
            $stmt = $pdo->prepare("SELECT id, nom, email, rol, created_at FROM usuaris {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
            foreach ($params as $k => $v) $stmt->bindValue($k, $v);
            $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $users = $stmt->fetchAll();
        }
        
        $totalPages = max(1, (int)ceil($total / $perPage));
        
        require_once __DIR__ . '/../../../view/admin/ClientsList.php';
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
        
        $pdo = Database::getConnection();
        if ($pdo) {
            $stmt = $pdo->prepare("DELETE FROM usuaris WHERE id = :id AND admin = 0");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        }
        
        header('Location: index.php?action=admin&admin_page=clients');
        exit;
    }
}