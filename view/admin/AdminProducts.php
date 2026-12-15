<?php
// Ambas presentaciones reciben el mismo listado y paginación.
// Selecciona tabla para table o compact y cuadrícula para el resto. Ambas plantillas reciben el mismo
// listado.
require __DIR__ . (in_array($view, ['table', 'compact'], true)
    ? '/AdminProductsTable.php'
    : '/AdminProductsGrid.php');
