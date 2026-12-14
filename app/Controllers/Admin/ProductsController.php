<?php
require_once __DIR__ . '/../../../model/AdminProductsModel.php';
require_once __DIR__ . '/../../../model/ArticleClass.php';

final class ProductsController
{
    private const LIST_URL = 'index.php?action=admin&admin_page=products';

    public function index(): void
    {
        $action = $_GET['admin_action'] ?? 'list';
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        $isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
        if ($isPost && ($csrfToken === '' || !hash_equals($csrfToken, (string) ($_POST['csrf_token'] ?? '')))) {
            renderSiteError(403);
        }

        // El alta y la edición comparten formulario. Al editar, cargamos la ficha para conservar el stock y la visibilidad que el formulario no envía.
        $productId = (int) ($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
        $product = ['titol' => '', 'cos' => '', 'preu' => 0, 'imatge' => '', 'stock' => 0, 'disponible' => true];
        if (in_array($action, ['view', 'edit', 'update', 'delete'], true)) {
            $product = adminProductById($productId);
            if (!$product) renderSiteError(404);
        } else {
            $productId = 0;
        }

        $errors = [];
        if ($isPost && in_array($action, ['store', 'update'], true)) {
            $product['titol'] = trim($_POST['titol'] ?? '');
            $product['cos'] = trim($_POST['cos'] ?? '');
            $product['imatge'] = trim($_POST['imatge'] ?? '');
            $price = filter_var($_POST['preu'] ?? '', FILTER_VALIDATE_FLOAT);
            if ($product['titol'] === '' || $product['cos'] === '') {
                $errors[] = 'Títol i descripció són obligatoris.';
            }
            if ($price === false || $price < 0) {
                $errors[] = 'Preu no vàlid.';
            } else {
                $product['preu'] = $price;
            }
            // Solo redirigimos después de guardar. Si hay errores, la vista recibe los valores introducidos y puede mostrarlos de nuevo.
            if (!$errors) {
                $saved = $productId
                    ? modifyArticle($productId, $product['titol'], $product['cos'], $price, $product['imatge'], (int) $product['stock'], (bool) $product['disponible'])
                    : addArticle($product['titol'], $product['cos'], $price, $product['imatge']);
                if ($saved) {
                    header('Location: ' . self::LIST_URL);
                    return;
                }
                $errors[] = 'No se ha podido guardar el producto.';
            }
        }

        // La visita por GET muestra la confirmación. Solo el envío posterior elimina la joya.
        if ($action === 'delete' && $isPost) {
            try {
                deleteArticleById($productId);
            } catch (Throwable $e) {
                error_log('Error eliminant article: ' . $e->getMessage());
            }
            header('Location: ' . self::LIST_URL);
            return;
        }

        $root = __DIR__ . '/../../../view/admin/';
        switch ($action) {
            case 'create':
            case 'edit':
            case 'store':
            case 'update':
                require $root . 'AdminProductsNew.php';
                break;
            case 'view':
                require $root . 'AdminProductsDetail.php';
                break;
            case 'delete':
                require $root . 'AdminProductsDelete.php';
                break;
            default:
                $page = max(1, (int) ($_GET['page'] ?? 1));
                $perPage = 20;
                $view = $_GET['view'] ?? 'grid';
                $search = trim($_GET['search'] ?? '');
                [$products, $total] = listAdminProducts($page, $perPage, $search);
                $totalPages = max(1, (int) ceil($total / $perPage));
                require $root . 'AdminProducts.php';
        }
    }
}
