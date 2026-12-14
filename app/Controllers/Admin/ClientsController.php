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
            // FIX: el placeholder :search estaba repetido y MySQL nativo (EMULATE_PREPARES=false) lo rechaza. Se separan los dos marcadores.
            $where = "WHERE nom LIKE :search_name OR email LIKE :search_email";
            $params[':search_name'] = "%{$search}%";
            $params[':search_email'] = "%{$search}%";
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
        
        // FIX: view/admin/ClientsList.php no existe; la vista real es AdminClients.php (antes el require lanzaba un fatal error).
        require_once __DIR__ . '/../../../view/admin/AdminClients.php';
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
            // FIX: la tabla usuaris no tiene columna "admin" (el rol está en "rol"), así que el DELETE lanzaba PDOException. Se protege al administrador con rol.
            $stmt = $pdo->prepare("DELETE FROM usuaris WHERE id = :id AND rol <> 'admin'");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        }
        
        header('Location: index.php?action=admin&admin_page=clients');
        exit;
    }
}