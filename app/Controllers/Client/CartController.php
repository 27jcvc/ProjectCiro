<?php
/**
 * CartController.php - Carret de compres del client
 * 
 * @package ProjectCiro\Controllers\Client
 */

require_once __DIR__ . '/../../../model/ArticleClass.php';

class CartController {
    public function index(): void {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $subtotal = 0.0;
        
        if (!empty($cart)) {
            $ids = array_keys($cart);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $pdo = Database::getConnection();
            if ($pdo) {
                $stmt = $pdo->prepare("SELECT id, titol, preu, imatge FROM articles WHERE id IN ($placeholders)");
                $stmt->execute($ids);
                $articles = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
                
                foreach ($cart as $id => $qty) {
                    if (isset($articles[$id])) {
                        $article = $articles[$id];
                        $price = (float)$article['preu'];
                        $lineTotal = $price * $qty;
                        $subtotal += $lineTotal;
                        $cartItems[] = [
                            'id' => $id,
                            'titol' => $article['titol'],
                            'preu' => $price,
                            'imatge' => $article['imatge'] ?? '',
                            'quantitat' => $qty,
                            'subtotal' => $lineTotal
                        ];
                    }
                }
            }
        }
        
        $shipping = $subtotal > 0 ? 0.0 : 0.0;
        $total = $subtotal + $shipping;
        
        require_once __DIR__ . '/../../../view/client/Cart.php';
    }
    
    public function add(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=shop');
            exit;
        }
        
        $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        
        if (!$articleId) {
            header('Location: index.php?action=shop');
            exit();
        }
        
        $pdo = Database::getConnection();
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT id FROM articles WHERE id = :id");
            $stmt->bindValue(':id', $articleId, PDO::PARAM_INT);
            $stmt->execute();
            if (!$stmt->fetch()) {
                header('Location: index.php?action=shop');
                exit();
            }
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$articleId])) {
            $_SESSION['cart'][$articleId] += $quantity;
        } else {
            $_SESSION['cart'][$articleId] = $quantity;
        }
        
        header('Location: index.php?action=client&client_page=cart');
        exit;
    }
    
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=client&client_page=cart');
            exit;
        }
        
        $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
        $quantity = max(0, (int)($_POST['quantity'] ?? 0));
        
        if (!$articleId) {
            header('Location: index.php?action=client&client_page=cart');
            exit;
        }
        
        if (!isset($_SESSION['cart'][$articleId])) {
            header('Location: index.php?action=client&client_page=cart');
            exit();
        }
        
        if ($quantity === 0) {
            unset($_SESSION['cart'][$articleId]);
        } else {
            $_SESSION['cart'][$articleId] = $quantity;
        }
        
        header('Location: index.php?action=client&client_page=cart');
        exit;
    }
    
    public function remove(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=client&client_page=cart');
            exit;
        }
        
        $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
        
        if (!$articleId) {
            header('Location: index.php?action=client&client_page=cart');
            exit();
        }
        
        unset($_SESSION['cart'][$articleId]);
        
        header('Location: index.php?action=client&client_page=cart');
        exit;
    }
    
    public function clear(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=client&client_page=cart');
            exit;
        }
        
        $_SESSION['cart'] = [];
        
        header('Location: index.php?action=client&client_page=cart');
        exit;
    }
}