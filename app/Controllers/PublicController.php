<?php
// Atiende las páginas públicas de inicio y contacto. Ambas comparten la navegación de la tienda.
use App\Helpers\View;

if ($action === 'contact') {
    // Conservamos el aviso mientras el formulario no tenga servicio de entrega.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') renderSiteError(503);
    View::render('public/contacto');
    return;
}
View::render('main/index');
