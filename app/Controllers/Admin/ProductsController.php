<?php
// La creación y edición comparten validaciones. Si la escritura falla solo se retiran los archivos creados en esta petición.
require_once __DIR__ . '/../../../model/AdminProductsModel.php';
require_once __DIR__ . '/../../../model/ArticleModel.php';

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

        require_once __DIR__ . '/../../Services/JewelPhotos.php';
        $categories = ['anells'=>'Anillos','collarets'=>'Collares','pendents'=>'Pendientes','polseres'=>'Pulseras','altres'=>'Otras'];
        $sizes = require __DIR__ . '/../../../config/ring_sizes.php';
        $gallery = json_decode($product['galeria'] ?? '[]', true) ?: [];
        if ($product['imatge']) array_unshift($gallery, $product['imatge']);
        $errors = [];
        if ($isPost && in_array($action, ['store', 'update'], true)) {
            $product['titol'] = trim($_POST['titol'] ?? '');
            $product['cos'] = trim($_POST['cos'] ?? '');
            foreach (['material', 'pedra'] as $field) {
                $product[$field] = trim($_POST[$field] ?? $product[$field] ?? '');
                if (mb_strlen($product[$field]) > 120) $errors[] = 'Material y piedra admiten hasta 120 caracteres cada uno.';
            }
            $category = $_POST['categoria'] ?? '';
            if ((!$productId || $category !== '') && !isset($categories[$category])) $errors[] = 'Categoría no válida.';
            $product['categoria'] = $category;
            $product['diametres'] = $category === 'anells' ? implode(',', array_intersect($sizes, (array) ($_POST['diametres'] ?? []))) : '';
            $stock = filter_var($_POST['stock'] ?? $product['stock'], FILTER_VALIDATE_INT);
            if ($stock === false || $stock < 0 || $stock > 2147483647) $errors[] = 'Estoc no vàlid.';
            else $product['stock'] = $stock;
            $price = filter_var($_POST['preu'] ?? '', FILTER_VALIDATE_FLOAT);
            if ($product['titol'] === '' || $product['cos'] === '') {
                $errors[] = 'Títol i descripció són obligatoris.';
            }
            if ($price === false || $price < 0 || $price > 99999999.99 || !is_finite($price)) {
                $errors[] = 'Preu no vàlid.';
            } else {
                $product['preu'] = $price;
            }
            // Solo redirigimos después de guardar. Si hay errores, la vista recibe los valores introducidos y puede mostrarlos de nuevo.
            if (!$errors) {
                $created = [];
                try {
                    $photos = jewelPhotos($gallery, (array) ($_POST['keep'] ?? []), $_FILES['photos'] ?? [],
                        trim($_POST['imatge'] ?? ''), $productId, $created);
                    saveAdminJewel($productId, $product, $photos);
                    $_SESSION['jewel_notice'] = $productId ? 'Joya actualizada' : 'Joya creada';
                    header('Location: ' . self::LIST_URL, true, 303);
                    return;
                } catch (Throwable $e) {
                    foreach ($created as $path) unlink($path);
                    if ($e instanceof DomainException) $errors[] = $e->getMessage();
                    elseif ($e instanceof PDOException && ($e->errorInfo[1] ?? 0) === 1062) $errors[] = 'Ya existe una joya con ese nombre.';
                    else {
                        error_log($e->getMessage());
                        $errors[] = 'No se ha podido guardar la joya.';
                    }
                }
            }
        }

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $view = in_array($_GET['view'] ?? '', ['table', 'compact'], true) ? $_GET['view'] : 'grid';
        $search = trim($_GET['search'] ?? '');
        $listUrl = self::LIST_URL . '&' . http_build_query(compact('page', 'view', 'search'));

        // La visita por GET muestra la confirmación. Solo el envío posterior elimina la joya.
        if ($action === 'delete' && $isPost) {
            try {
                $_SESSION['jewel_notice'] = deleteArticleById($productId) ? 'Joya eliminada' : 'No se pudo eliminar la joya.';
            } catch (Throwable $e) {
                $_SESSION['jewel_notice'] = 'No se pudo eliminar la joya. Comprueba si tiene pedidos asociados.';
                error_log('Error eliminant article: ' . $e->getMessage());
            }
            header('Location: ' . $listUrl, true, 303);
            return;
        }

        $jewelNotice = $_SESSION['jewel_notice'] ?? null;
        unset($_SESSION['jewel_notice']);
        $imageUrl = is_string($_POST['imatge'] ?? null) ? $_POST['imatge'] : '';
        $context = compact('product', 'productId', 'jewelNotice', 'listUrl', 'categories', 'gallery');
        switch ($action) {
            case 'create':
            case 'edit':
            case 'store':
            case 'update':
                \App\Helpers\View::render('admin/AdminProductsNew', $context + compact('errors', 'categories', 'sizes', 'gallery', 'imageUrl'));
                break;
            case 'view':
                \App\Helpers\View::render('admin/AdminProductsDetail', $context);
                break;
            case 'delete':
                // El listado reutiliza $product en el bucle. Conservamos el objetivo por separado.
                $context['deleteTarget'] = $product;
                $context['cancelUrl'] = ($_GET['from'] ?? '') === 'detail'
                    ? $listUrl . '&admin_action=view&id=' . $productId : $listUrl;
                // Continúa para mostrar el catálogo bajo el diálogo.
            default:
                $perPage = 20;
                [$products, $total] = listAdminProducts($page, $perPage, $search);
                $totalPages = max(1, (int) ceil($total / $perPage));
                if ($page > $totalPages) {
                    $page = $totalPages;
                    [$products, $total] = listAdminProducts($page, $perPage, $search);
                }
                \App\Helpers\View::render('admin/AdminProducts', $context + compact('page', 'view', 'search', 'products', 'total', 'totalPages'));
        }
    }
}
