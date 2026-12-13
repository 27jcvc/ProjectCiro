<?php
/**
 * DashboardController.php - Tauler de client
 * 
 * @package ProjectCiro\Controllers\Client
 */

require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../model/ArticleClass.php';

class DashboardController {
    public function index(): void {
        $userId = (int)$_SESSION['user_id'];
        $user = getUserById($userId);
        
        // Estadístiques del client
        $ordersCount = 0;
        $favoritesCount = 0;
        $totalSpent = 0.0;
        
        try {
            $pdo = Database::getConnection();
            if ($pdo) {
                $hasOrders = $pdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn();
                $hasFavorites = $pdo->query("SHOW TABLES LIKE 'favoritos'")->fetchColumn();
                
                if ($hasOrders) {
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuari_id = :uid");
                    $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
                    $stmt->execute();
                    $ordersCount = (int)$stmt->fetchColumn();
                    
                    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE usuari_id = :uid AND estat != 'cancel·lat'");
                    $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
                    $stmt->execute();
                    $totalSpent = (float)$stmt->fetchColumn() ?? 0.0;
                }
                if ($hasFavorites) {
                    $favoritesCount = (int)$pdo->query("SELECT COUNT(*) FROM favoritos WHERE usuari_id = $userId")->fetchColumn() ?? 0;
                }
            }
        } catch (Throwable $e) {
            error_log("Error client dashboard: " . $e->getMessage());
        }
        
        require_once __DIR__ . '/../../../view/client/Dashboard.php';
    }
}