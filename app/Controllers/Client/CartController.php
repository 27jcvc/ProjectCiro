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
                // FIX: PDO::FETCH_KEY_PAIR exige exactamente 2 columnas y aquí se seleccionan 4, por lo que lanzaba PDOException y la cesta no cargaba. Se indexa el resultado por id manualmente.
                $articles = [];
                foreach ($stmt->fetchAll() as $row) {
                    $articles[$row['id']] = $row;
                }

                foreach ($cart as $id => $item) {
                    if (!isset($articles[$id])) {
                        continue;
                    }
                    // FIX: AjaxController guarda ['quantity' => n] y este controlador guardaba un entero; con el formato de array, "$price * $qty" provocaba un TypeError. Se aceptan ambos.
                    $qty = is_array($item) ? (int)($item['quantity'] ?? 0) : (int)$item;
                    if ($qty <= 0) {
                        continue;
                    }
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
        
        $articleData = ['titol' => '', 'preu' => 0, 'imatge' => ''];
        $pdo = Database::getConnection();
        if ($pdo) {
            // FIX: solo se seleccionaba el id, así que no había datos para guardar el artículo en el formato que espera el resto del carrito.
            $stmt = $pdo->prepare("SELECT id, titol, preu, imatge FROM articles WHERE id = :id");
            $stmt->bindValue(':id', $articleId, PDO::PARAM_INT);
            $stmt->execute();
            $articleData = $stmt->fetch();
            if (!$articleData) {
                header('Location: index.php?action=shop');
                exit();
            }
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // FIX: se guardaba un entero, mientras que AjaxController guarda ['id','titol','preu','imatge','quantity']. Esa mezcla rompía la cesta y los totales. Ahora se usa el mismo formato en ambos flujos.
        $existingQty = isset($_SESSION['cart'][$articleId])
            ? (is_array($_SESSION['cart'][$articleId]) ? (int)($_SESSION['cart'][$articleId]['quantity'] ?? 0) : (int)$_SESSION['cart'][$articleId])
            : 0;
        $_SESSION['cart'][$articleId] = [
            'id' => $articleId,
            'titol' => $articleData['titol'] ?? '',
            'preu' => $articleData['preu'] ?? 0,
            'imatge' => $articleData['imatge'] ?? '',
            'quantity' => $existingQty + $quantity
        ];
        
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
            // FIX: se sobrescribía el artículo con un entero y se perdían titol/preu/imatge. Se actualiza solo la cantidad del formato de array.
            $item = $_SESSION['cart'][$articleId];
            if (is_array($item)) {
                $item['quantity'] = $quantity;
                $_SESSION['cart'][$articleId] = $item;
            } else {
                // Compatibilidad con sesiones antiguas que aún guarden un entero.
                $_SESSION['cart'][$articleId] = $quantity;
            }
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