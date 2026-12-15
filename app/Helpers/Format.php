<?php
namespace App\Helpers;

/** Formatos compartidos por las plantillas. El escape HTML corresponde al lugar de salida. */
final class Format
{
    public static function price(float|int|string|null $amount): string
    {
        return number_format((float) $amount, 2, ',', '.') . ' €';
    }

    /** Combina nombre y último apellido. Con una sola palabra toma dos letras. */
    public static function initials(string $name): string
    {
        $name = trim($name) ?: 'Usuari';
        $parts = preg_split('/\s+/u', $name) ?: [$name];
        return mb_strtoupper(count($parts) > 1
            ? mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1)
            : mb_substr($name, 0, 2));
    }
}
