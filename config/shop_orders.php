<?php
// Opciones de ordenación de la tienda. La clave identifica la opción seleccionada y permite reutilizarla en las preferencias del cliente.
// Etiqueta, columna y dirección para el catálogo y las preferencias de la cuenta.
const SHOP_ORDERS = [
    'new' => ['Novetats', 'id', 'DESC'],
    'price-asc' => ['Preu ascendent', 'preu', 'ASC'],
    'price-desc' => ['Preu descendent', 'preu', 'DESC'],
    'name-asc' => ['Nom (A–Z)', 'titol', 'ASC'],
    'name-desc' => ['Nom (Z–A)', 'titol', 'DESC'],
];
