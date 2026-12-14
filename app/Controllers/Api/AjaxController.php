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
    $wishlist = array_values(array_unique(array_filter(array_map('intval', $_SESSION['wishlist'] ?? []))));

    // Quan hi ha sessió, els preferits també viuen a la base de dades perquè el panell del client i la botiga comparteixin estat.
    if (!empty($_SESSION['user_id'])) {
        try {
            $db = Database::getConnection();
            if ($db && $db->query("SHOW TABLES LIKE 'favoritos'")->fetchColumn()) {
                $stmt = $db->prepare("SELECT article_id FROM favoritos WHERE usuari_id = :uid");
                $stmt->bindValue(':uid', (int) $_SESSION['user_id'], PDO::PARAM_INT);
                $stmt->execute();
                $dbIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
                $wishlist = array_values(array_unique(array_merge($wishlist, $dbIds)));
            }
        } catch (Throwable $e) {
            error_log('Error carregant preferits: ' . $e->getMessage());
        }
    }

    return $wishlist;
}

function saveWishlist(array $wishlist): void {
    $_SESSION['wishlist'] = $wishlist;
}

/**
 * Manté la taula favoritos sincronitzada amb els preferits de la sessió.
 */
function persistWishlistItem(int $userId, int $articleId, bool $add): void {
    try {
        $db = Database::getConnection();
        if (!$db || !$db->query("SHOW TABLES LIKE 'favoritos'")->fetchColumn()) {
            return;
        }

        if ($add) {
            $stmt = $db->prepare("INSERT IGNORE INTO favoritos (usuari_id, article_id) SELECT :uid, id FROM articles WHERE id = :aid");
        } else {
            $stmt = $db->prepare("DELETE FROM favoritos WHERE usuari_id = :uid AND article_id = :aid");
        }
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':aid', $articleId, PDO::PARAM_INT);
        $stmt->execute();
    } catch (Throwable $e) {
        error_log('Error guardant preferits: ' . $e->getMessage());
    }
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
                'cart_count' => calculateCartCount($cart),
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
                'cart_count' => calculateCartCount($cart),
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
                'cart_count' => calculateCartCount($cart),
                'cart_total' => calculateCartTotal($cart),
                'cart' => array_values($cart)
            ], 'Artículo eliminado del carrito');
            break;
            
        case 'cart_get':
            $cart = getCart();
            ajaxSuccess([
                'cart' => array_values($cart),
                'count' => calculateCartCount($cart),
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

            if (empty($_SESSION['user_id'])) {
                ajaxError('Inicia sessió per guardar els teus preferits.', 401, ['code' => 'auth_required']);
            }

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
            persistWishlistItem((int) $_SESSION['user_id'], (int) $articleId, $added);

            ajaxSuccess([
                'wishlist' => $wishlist,
                'count' => count($wishlist),
                'added' => $added
            ], $message);
            break;
            
        case 'wishlist_get':
            if (empty($_SESSION['user_id'])) {
                ajaxError('Inicia sessió per guardar els teus preferits.', 401, ['code' => 'auth_required']);
            }

            $wishlist = getWishlist();
            saveWishlist($wishlist);
            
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
            $priceMax = (float)($_GET['price_max'] ?? 0);
            // Treat 0 as no limit for priceMax (use == for float comparison)
            if ($priceMax == 0) $priceMax = PHP_FLOAT_MAX;
            $category = $_GET['category'] ?? 'all';
            
            try {
                $articles = getArticlesFiltered($limit, ($page - 1) * $limit, $search, $sort, $order, $priceMin, $priceMax, $category);
                $total = getTotalArticlesFiltered($search, $priceMin, $priceMax, $category);
            } catch (Throwable $e) {
                error_log("articles_filter error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
                ajaxError('Error al filtrar artículos: ' . $e->getMessage(), 500);
            }
            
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
            
        case 'product_toggle_available':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') ajaxError('Método no permitido', 405);
            
            $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
            $available = filter_var($_POST['available'] ?? '', FILTER_VALIDATE_BOOLEAN);
            
            if (!$articleId) ajaxError('ID de artículo inválido', 400);
            
            $db = Database::getConnection();
            if (!$db) ajaxError('Error de base de datos', 500);
            
            $stmt = $db->prepare('UPDATE articles SET disponible = :disponible WHERE id = :id');
            $stmt->bindValue(':id', $articleId, PDO::PARAM_INT);
            $stmt->bindValue(':disponible', $available ? 1 : 0, PDO::PARAM_INT);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                ajaxError('Artículo no encontrado', 404);
            }
            
            ajaxSuccess([
                'article_id' => $articleId,
                'disponible' => $available
            ], 'Disponibilidad actualizada');
            break;

        default:
            ajaxError('Acción AJAX no válida: ' . $action, 400);
    }
} catch (Throwable $e) {
    error_log("AJAX Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    ajaxError('Error interno del servidor', 500);
}

// FIX: array_column() sobre un carrito antiguo con enteros generaba warnings y contaba 0. Se toleran ambos formatos, igual que en calculateCartTotal().
function calculateCartCount(array $cart): int {
    $count = 0;
    foreach ($cart as $item) {
        $count += is_array($item) ? (int)($item['quantity'] ?? 0) : (int)$item;
    }
    return $count;
}

function calculateCartTotal(array $cart): float {
    $total = 0;
    foreach ($cart as $item) {
        // FIX: sesiones antiguas podían guardar un entero; acceder a $item['preu'] sobre un int genera warning y total 0. Se toleran ambos formatos.
        if (!is_array($item)) {
            continue;
        }
        $total += (float)($item['preu'] ?? 0) * (int)($item['quantity'] ?? 0);
    }
    return round($total, 2);
}

function getArticlesFiltered(int $limit, int $offset, string $search = '', string $sort = 'id', string $order = 'DESC', float $priceMin = 0, float $priceMax = PHP_FLOAT_MAX, string $category = 'all'): array {
    $db = Database::getConnection();
    if (!$db) return [];
    
    $allowedSort = ['id', 'titol', 'preu'];
    $sort = in_array($sort, $allowedSort) ? $sort : 'id';
    $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';
    
    $conditions = [];
    $params = [];
    
    if ($search !== '') {
        // FIX: :search aparecía dos veces en el SQL; con ATTR_EMULATE_PREPARES=false MySQL rechaza el parámetro repetido y el filtro AJAX devolvía error 500. Se usan dos marcadores.
        $conditions[] = '(titol LIKE :search_title OR cos LIKE :search_body)';
        $params[':search_title'] = "%$search%";
        $params[':search_body'] = "%$search%";
    }
    
    // Category filtering based on title/description keywords
    if ($category !== 'all') {
        $categoryKeywords = [
            'anells' => ['anell', 'anillo', 'sortija'],
            'collarets' => ['collaret', 'collar', 'gargantilla', 'colgante', 'penjoll'],
            'pendents' => ['pendent', 'pendiente', 'arracada', 'argolla'],
            'polseres' => ['polsera', 'pulsera', 'bracalet', 'brazalete', 'escrava'],
        ];
        
        if (isset($categoryKeywords[$category])) {
            $keywords = $categoryKeywords[$category];
            $keywordConditions = [];
            foreach ($keywords as $index => $keyword) {
                // Use unique parameter names for titol and cos to avoid PDO parameter reuse issues
                $paramNameTitol = ":cat_kw_titol_$index";
                $paramNameCos = ":cat_kw_cos_$index";
                $keywordConditions[] = "(titol LIKE $paramNameTitol OR cos LIKE $paramNameCos)";
                $params[$paramNameTitol] = "%$keyword%";
                $params[$paramNameCos] = "%$keyword%";
            }
            $conditions[] = '(' . implode(' OR ', $keywordConditions) . ')';
        }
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

function getTotalArticlesFiltered(string $search = '', float $priceMin = 0, float $priceMax = PHP_FLOAT_MAX, string $category = 'all'): int {
    $db = Database::getConnection();
    if (!$db) return 0;
    
    $conditions = [];
    $params = [];
    
    if ($search !== '') {
        // FIX: mismo placeholder duplicado que en getArticlesFiltered().
        $conditions[] = '(titol LIKE :search_title OR cos LIKE :search_body)';
        $params[':search_title'] = "%$search%";
        $params[':search_body'] = "%$search%";
    }
    
    if ($category !== 'all') {
        $categoryKeywords = [
            'anells' => ['anell', 'anillo', 'sortija'],
            'collarets' => ['collaret', 'collar', 'gargantilla', 'colgante', 'penjoll'],
            'pendents' => ['pendent', 'pendiente', 'arracada', 'argolla'],
            'polseres' => ['polsera', 'pulsera', 'bracalet', 'brazalete', 'escrava'],
        ];
        
        if (isset($categoryKeywords[$category])) {
            $keywords = $categoryKeywords[$category];
            $keywordConditions = [];
            foreach ($keywords as $index => $keyword) {
                // Use unique parameter names for titol and cos to avoid PDO parameter reuse issues
                $paramNameTitol = ":cat_kw_titol_$index";
                $paramNameCos = ":cat_kw_cos_$index";
                $keywordConditions[] = "(titol LIKE $paramNameTitol OR cos LIKE $paramNameCos)";
                $params[$paramNameTitol] = "%$keyword%";
                $params[$paramNameCos] = "%$keyword%";
            }
            $conditions[] = '(' . implode(' OR ', $keywordConditions) . ')';
        }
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