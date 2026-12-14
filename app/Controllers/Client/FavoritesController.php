<?php

require_once __DIR__ . '/../../../model/FavoritesModel.php';
require_once __DIR__ . '/../../../model/CatalogModel.php';
/**
 * Afegeix un article real a la cistella de la sessió.
 */
if (!function_exists('clientPanelAddArticleToCart')) {
    function clientPanelAddArticleToCart(int $articleId): bool
    {
        $article = getArticleByIdApi($articleId);
        if (!$article) {
            return false;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (isset($cart[$articleId]) && is_array($cart[$articleId])) {
            $cart[$articleId]['quantity'] = (int) ($cart[$articleId]['quantity'] ?? 0) + 1;
        } else {
            $cart[$articleId] = [
                'id' => $articleId,
                'titol' => $article['titol'],
                'preu' => $article['preu'],
                'imatge' => $article['imatge'],
                'quantity' => 1,
            ];
        }
        $_SESSION['cart'] = $cart;

        return true;
    }
}

$userId = (int) $_SESSION['user_id'];
$sessionIds = array_values(array_unique(array_filter(array_map('intval', $_SESSION['wishlist'] ?? []))));


// Accions reals del panell (el CSRF ja es valida a ClientController)
$favAction = (string) ($_POST['fav_action'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($favAction, ['remove', 'add', 'add_all'], true)) {
    if ($favAction === 'remove') {
        $articleId = (int) ($_POST['article_id'] ?? 0);
        if ($articleId > 0) {
            persistWishlistItem($userId, $articleId, false);
            $_SESSION['wishlist'] = array_values(array_diff(
                array_map('intval', $_SESSION['wishlist'] ?? []),
                [$articleId]
            ));
            $_SESSION['client_flash'] = ['type' => 'success', 'message' => 'Article eliminat de la llista de preferits.'];
        }
        header('Location: index.php?action=client&client_page=favorites');
        exit;
    }

    if ($favAction === 'add') {
        $articleId = (int) ($_POST['article_id'] ?? 0);
        if (clientPanelAddArticleToCart($articleId)) {
            $_SESSION['client_flash'] = ['type' => 'success', 'message' => 'Article afegit a la cistella.'];
        }
        header('Location: index.php?action=client&client_page=favorites');
        exit;
    }

    if ($favAction === 'add_all') {
        $dbIds = clientFavoriteIds($userId);
        $allIds = array_values(array_unique(array_merge($dbIds, $sessionIds)));
        $added = 0;
        foreach ($allIds as $articleId) {
            if (clientPanelAddArticleToCart((int) $articleId)) {
                $added++;
            }
        }
        $_SESSION['client_flash'] = [
            'type' => $added > 0 ? 'success' : 'error',
            'message' => $added > 0
                ? $added . ' article' . ($added === 1 ? '' : 's') . ' afegit' . ($added === 1 ? '' : 's') . ' a la cistella.'
                : 'No hi havia cap article per afegir a la cistella.',
        ];
        header('Location: index.php?action=client&client_page=' . ($added > 0 ? 'cart' : 'favorites'));
        exit;
    }
}
[$favorites, $_SESSION['wishlist']] = loadClientFavorites($userId, $sessionIds);
$favoritesCount = count($favorites);
