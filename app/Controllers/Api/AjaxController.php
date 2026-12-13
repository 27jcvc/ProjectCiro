<?php
/**
 * AjaxController.php - Endpoints AJAX per peticions asíncrones
 * 
 * @package ProjectCiro\Controllers\Api
 */

require_once __DIR__ . '/../../../model/ArticleClass.php';
require_once __DIR__ . '/../../../model/UserModel.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
$acceptsJson = strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;

function ajaxSuccess(mixed $data = null, string $message = ''): never {
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function ajaxError(string $message, int $code = 400, mixed $errors = null): never {
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'errors' => $errors
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function getCart(): array {
    return $_SESSION['cart'] ?? [];
}

function saveCart(array $cart): void {
    $_SESSION['cart'] = $cart;
}

function getWishlist(): array {
    return $_SESSION['wishlist'] ?? [];
}

function saveWishlist(array $wishlist): void {
    $_SESSION['wishlist'] = $wishlist;
}

$action = $_GET['ajax_action'] ?? ($_POST['ajax_action'] ?? '');

try {
    switch ($action) {
        // CARRITO
        case 'cart_add':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') ajaxError('Método no permitido', 405);
            
            $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
            $quantity = max(1, (int)($_POST['quantity'] ?? 1));
            
            if (!$articleId) ajaxError('ID de artículo inválido', 400);
            
            $article = getArticleByIdApi($articleId);
            if (!$article) ajaxError('Artículo no encontrado', 404);
            
            $cart = getCart();
            
            if (isset($cart[$articleId])) {
                $cart[$articleId]['quantity'] += $quantity;
            } else {
                $cart[$articleId] = [
                    'id' => $articleId,
                    'titol' => $article['titol'],
                    'preu' => $article['preu'],
                    'imatge' => $article['imatge'],
                    'quantity' => $quantity
                ];
            }
            
            saveCart($cart);
            
            ajaxSuccess([
                'cart_count' => array_sum(array_column($cart, 'quantity')),
                'cart_total' => calculateCartTotal($cart),
                'item' => $cart[$articleId]
            ], 'Artículo añadido al carrito');
            break;
            
        case 'cart_update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') ajaxError('Método no permitido', 405);
            
            $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
            $quantity = max(0, (int)($_POST['quantity'] ?? 0));
            
            if (!$articleId) ajaxError('ID de artículo inválido', 400);
            
            $cart = getCart();
            
            if (!isset($cart[$articleId])) {
                ajaxError('Artículo no está en el carrito', 404);
            }
            
            if ($quantity === 0) {
                unset($cart[$articleId]);
            } else {
                $cart[$articleId]['quantity'] = $quantity;
            }
            
            saveCart($cart);
            
            ajaxSuccess([
                'cart_count' => array_sum(array_column($cart, 'quantity')),
                'cart_total' => calculateCartTotal($cart),
                'cart' => array_values($cart)
            ], 'Carrito actualizado');
            break;
            
        case 'cart_remove':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') ajaxError('Método no permitido', 405);
            
            $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
            
            if (!$articleId) ajaxError('ID de artículo inválido', 400);
            
            $cart = getCart();
            unset($cart[$articleId]);
            saveCart($cart);
            
            ajaxSuccess([
                'cart_count' => array_sum(array_column($cart, 'quantity')),
                'cart_total' => calculateCartTotal($cart),
                'cart' => array_values($cart)
            ], 'Artículo eliminado del carrito');
            break;
            
        case 'cart_get':
            $cart = getCart();
            ajaxSuccess([
                'cart' => array_values($cart),
                'count' => array_sum(array_column($cart, 'quantity')),
                'total' => calculateCartTotal($cart)
            ]);
            break;
            
        case 'cart_clear':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') ajaxError('Método no permitido', 405);
            
            $_SESSION['cart'] = [];
            ajaxSuccess(['cart' => [], 'count' => 0, 'total' => 0], 'Carrito vaciado');
            break;
            
        // WISHLIST / FAVORITOS
        case 'wishlist_toggle':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') ajaxError('Método no permitido', 405);
            
            $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
            
            if (!$articleId) ajaxError('ID de artículo inválido', 400);
            
            $article = getArticleByIdApi($articleId);
            if (!$article) ajaxError('Artículo no encontrado', 404);
            
            $wishlist = getWishlist();
            $isInWishlist = in_array($articleId, $wishlist);
            
            if ($isInWishlist) {
                $wishlist = array_values(array_diff($wishlist, [$articleId]));
                $message = 'Eliminado de favoritos';
                $added = false;
            } else {
                $wishlist[] = $articleId;
                $message = 'Añadido a favoritos';
                $added = true;
            }
            
            saveWishlist($wishlist);
            
            ajaxSuccess([
                'wishlist' => $wishlist,
                'count' => count($wishlist),
                'added' => $added
            ], $message);
            break;
            
        case 'wishlist_get':
            $wishlist = getWishlist();
            
            $articles = [];
            if (!empty($wishlist)) {
                $placeholders = implode(',', array_fill(0, count($wishlist), '?'));
                $db = Database::getConnection();
                if ($db) {
                    $stmt = $db->prepare("SELECT id, titol, preu, imatge FROM articles WHERE id IN ($placeholders)");
                    $stmt->execute($wishlist);
                    $articles = $stmt->fetchAll();
                }
            }
            
            ajaxSuccess([
                'wishlist' => $articles,
                'count' => count($articles),
                'ids' => $wishlist
            ]);
            break;
            
        // ARTICLES (FILTRADO/BÚSQUEDA AJAX)
        case 'articles_filter':
            $page = max(1, (int)($_GET['page'] ?? 1));
            $limit = min(50, max(1, (int)($_GET['limit'] ?? 12)));
            $search = $_GET['search'] ?? '';
            $sort = $_GET['sort'] ?? 'id';
            $order = strtoupper($_GET['order'] ?? 'DESC');
            $priceMin = (float)($_GET['price_min'] ?? 0);
            $priceMax = (float)($_GET['price_max'] ?? PHP_FLOAT_MAX);
            
            $articles = getArticlesFiltered($limit, ($page - 1) * $limit, $search, $sort, $order, $priceMin, $priceMax);
            $total = getTotalArticlesFiltered($search, $priceMin, $priceMax);
            
            ajaxSuccess([
                'articles' => $articles,
                'pagination' => [
                    'page' => $page,
                    'limit' => $limit,
                    'total' => $total,
                    'pages' => (int)ceil($total / $limit)
                ]
            ]);
            break;
            
        // USER PROFILE
        case 'user_profile':
            if (empty($_SESSION['user_id'])) {
                ajaxError('No autenticado', 401);
            }
            
            $user = getUserById((int)$_SESSION['user_id']);
            if (!$user) {
                ajaxError('Usuario no encontrado', 404);
            }
            
            unset($user['password']);
            ajaxSuccess($user);
            break;
            
        default:
            ajaxError('Acción AJAX no válida: ' . $action, 400);
    }
} catch (Throwable $e) {
    error_log("AJAX Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    ajaxError('Error interno del servidor', 500);
}

function calculateCartTotal(array $cart): float {
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['preu'] * $item['quantity'];
    }
    return round($total, 2);
}

function getArticlesFiltered(int $limit, int $offset, string $search = '', string $sort = 'id', string $order = 'DESC', float $priceMin = 0, float $priceMax = PHP_FLOAT_MAX): array {
    $db = Database::getConnection();
    if (!$db) return [];
    
    $allowedSort = ['id', 'titol', 'preu'];
    $sort = in_array($sort, $allowedSort) ? $sort : 'id';
    $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';
    
    $conditions = [];
    $params = [];
    
    if ($search !== '') {
        $conditions[] = '(titol LIKE :search OR cos LIKE :search)';
        $params[':search'] = "%$search%";
    }
    
    if ($priceMin > 0) {
        $conditions[] = 'preu >= :price_min';
        $params[':price_min'] = $priceMin;
    }
    
    if ($priceMax < PHP_FLOAT_MAX) {
        $conditions[] = 'preu <= :price_max';
        $params[':price_max'] = $priceMax;
    }
    
    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
    
    $sql = "SELECT id, titol, cos, preu, imatge FROM articles $where ORDER BY $sort $order LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($sql);
    
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    return $stmt->fetchAll();
}

function getTotalArticlesFiltered(string $search = '', float $priceMin = 0, float $priceMax = PHP_FLOAT_MAX): int {
    $db = Database::getConnection();
    if (!$db) return 0;
    
    $conditions = [];
    $params = [];
    
    if ($search !== '') {
        $conditions[] = '(titol LIKE :search OR cos LIKE :search)';
        $params[':search'] = "%$search%";
    }
    
    if ($priceMin > 0) {
        $conditions[] = 'preu >= :price_min';
        $params[':price_min'] = $priceMin;
    }
    
    if ($priceMax < PHP_FLOAT_MAX) {
        $conditions[] = 'preu <= :price_max';
        $params[':price_max'] = $priceMax;
    }
    
    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
    
    $sql = "SELECT COUNT(*) FROM articles $where";
    $stmt = $db->prepare($sql);
    
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    
    $stmt->execute();
    return (int)$stmt->fetchColumn();
}

function getArticleByIdApi(int $id): array|false {
    $db = Database::getConnection();
    if (!$db) return false;
    
    $stmt = $db->prepare('SELECT id, titol, cos, preu, imatge FROM articles WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetch() ?: false;
}