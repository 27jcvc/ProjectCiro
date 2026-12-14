<?php
/**
 * DashboardController.php - Panel de administración principal
 * 
 * @package ProjectCiro\Controllers\Admin
 */

require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../model/ArticleClass.php';

class DashboardController {
    public function index(): void {
        // Estadísticas
        $stats = $this->getStats();
        
        // Últimos usuarios
        $recentUsers = $this->getRecentUsers();
        
        // FIX: AdminDashboard.php es un fragmento sin layout; se incluía directamente y el panel salía sin cabecera, menú ni estilos. Se captura su salida y se inyecta en AdminLayout.
        ob_start();
        require_once __DIR__ . '/../../../view/admin/AdminDashboard.php';
        $adminContent = ob_get_clean();
        require_once __DIR__ . '/../../../view/admin/AdminLayout.php';
    }
    
    private function getStats(): array {
        $pdo = Database::getConnection();
        if (!$pdo) return [
            'users' => 0,
            'products' => 0,
            'orders' => 0,
            'revenue' => 0.0
        ];
        
        try {
            $stats = [
                'users' => (int)$pdo->query("SELECT COUNT(*) FROM usuaris")->fetchColumn(),
                'products' => (int)$pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn(),
            ];
            
            // Verificar si existe tabla pedidos
            $hasOrders = $pdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn();
            if ($hasOrders) {
                $stats['orders'] = (int)$pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
                $stats['revenue'] = (float)$pdo->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estat != 'cancel·lat'")->fetchColumn();
            } else {
                $stats['orders'] = 0;
                $stats['revenue'] = 0.0;
            }
            
            return $stats;
        } catch (Throwable $e) {
            error_log("Error stats admin: " . $e->getMessage());
            return ['users' => 0, 'products' => 0, 'orders' => 0, 'revenue' => 0.0];
        }
    }
    
    private function getRecentUsers(int $limit = 5): array {
        $pdo = Database::getConnection();
        if (!$pdo) return [];
        
        try {
            $stmt = $pdo->query("SELECT id, nom, email, rol, created_at FROM usuaris ORDER BY created_at DESC LIMIT $limit");
            return $stmt->fetchAll();
        } catch (Throwable $e) {
            error_log("Error recent users: " . $e->getMessage());
            return [];
        }
    }
}