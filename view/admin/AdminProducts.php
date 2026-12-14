<?php
// Ambas presentaciones reciben el mismo listado y paginación.
require __DIR__ . (in_array($view, ['table', 'compact'], true)
    ? '/AdminProductsTable.php'
    : '/AdminProductsGrid.php');
