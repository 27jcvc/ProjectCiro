<?php
// Agrupa las conversiones de presentación. Un valor preparado para leerse en pantalla puede incluir separadores o símbolos que no forman parte del dato original.
namespace App\Helpers;

/** Formatos compartidos por las plantillas. El escape HTML corresponde al lugar de salida. */
final class Format
{
    /**
     * Formatea un importe para mostrarlo en la tienda.
     *
     * @param float|int|string|null $amount Importe en euros, por ejemplo 49.90.
     * @return string Precio listo para imprimir.
     */
    public static function price(float|int|string|null $amount): string
    {
        return number_format((float) $amount, 2, ',', '.') . ' €';
    }

    /** Combina nombre y último apellido. Con una sola palabra toma dos letras. */
    // Método estático que permite calcular las iniciales sin crear un objeto Format.
    /**
     * Extrae las iniciales del nombre.
     *
     * @param string $name Nombre completo, por ejemplo Ana Puig.
     * @return string Iniciales para el avatar.
     */
    public static function initials(string $name): string
    {
        $name = trim($name) ?: 'Usuari';
        $parts = preg_split('/\s+/u', $name) ?: [$name];
        // Con varias palabras usamos la primera y la última inicial. Con una sola usamos dos letras.
        // Las funciones mb_ conservan tildes como la de Álvaro.
        return mb_strtoupper(count($parts) > 1
            ? mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1)
            : mb_substr($name, 0, 2));
    }
}
