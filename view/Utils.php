<?php

/**
 * Convierte el mensaje en texto HTML seguro para evitar interpretar etiquetas recibidas.
 * 
 * @param string $mensaje
 * @return void
 */
function mostrarMensaje(string $mensaje): void
{
    echo '<p>' . htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') . '</p>';
}