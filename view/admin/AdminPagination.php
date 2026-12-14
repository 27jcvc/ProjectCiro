<?php if ($totalPages > 1): ?>
<nav aria-label="Paginación" class="flex gap-4 mt-4">
    <?php foreach (['Anterior' => $page - 1, 'Siguiente' => $page + 1] as $label => $target): ?>
        <?php if ($target >= 1 && $target <= $totalPages): ?>
            <a class="underline" href="?<?= htmlspecialchars(http_build_query([
                'action' => 'admin', 'admin_page' => $currentPage, 'page' => $target,
                'search' => $search, 'view' => $view ?? null, 'status' => $status ?? null,
            ])) ?>"><?= $label ?></a>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
<?php endif; ?>
