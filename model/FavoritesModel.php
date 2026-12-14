<?php

function clientFavoriteIds(int $userId): array
{
    $pdo = Database::getConnection();
    $dbIds = [];
    if ($pdo) {
        $hasFavoritesTable = (bool) $pdo->query("SHOW TABLES LIKE 'favoritos'")->fetchColumn();

        if ($hasFavoritesTable) {
            $stmt = $pdo->prepare("SELECT article_id FROM favoritos WHERE usuari_id = :uid ORDER BY created_at DESC");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $dbIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
        }
    }
    return $dbIds;
}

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

function loadClientFavorites(int $userId, array $sessionIds): array
{
    $pdo = Database::getConnection();
    $hasFavoritesTable = $pdo && $pdo->query("SHOW TABLES LIKE 'favoritos'")->fetchColumn();
    $favorites = [];
    $mergedIds = $sessionIds;
    // Sincronitza els preferits de sessió amb la base de dades perquè el panell i la botiga comparteixin estat.
    if ($pdo && $hasFavoritesTable) {
        $insertStmt = $pdo->prepare("INSERT IGNORE INTO favoritos (usuari_id, article_id) SELECT :uid, id FROM articles WHERE id = :aid");
        foreach ($sessionIds as $sessionArticleId) {
            $insertStmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $insertStmt->bindValue(':aid', $sessionArticleId, PDO::PARAM_INT);
            $insertStmt->execute();
        }

        $stmt = $pdo->prepare("SELECT article_id FROM favoritos WHERE usuari_id = :uid ORDER BY created_at DESC");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $dbIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

        $mergedIds = array_values(array_unique(array_merge($sessionIds, $dbIds)));

        $stmt = $pdo->prepare("SELECT a.* FROM articles a INNER JOIN favoritos f ON a.id = f.article_id WHERE f.usuari_id = :uid ORDER BY f.created_at DESC, f.id DESC");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $favorites = $stmt->fetchAll();
    } elseif ($pdo && !empty($sessionIds)) {
        $placeholders = implode(',', array_fill(0, count($sessionIds), '?'));
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id IN ($placeholders)");
        $stmt->execute($sessionIds);
        $favorites = $stmt->fetchAll();
    }
    return [$favorites, $mergedIds];
}

function wishlistArticles(array $wishlist): array
{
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
    return $articles;
}
