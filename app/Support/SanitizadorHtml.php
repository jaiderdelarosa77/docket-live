<?php

namespace App\Support;

use HTMLPurifier;
use HTMLPurifier_Config;

class SanitizadorHtml
{
    /**
     * Limpia el HTML que llega desde el editor TipTap antes de guardarlo, para
     * evitar XSS almacenado (la petición AJAX podría no venir del editor real).
     * Solo permite lo que TipTap produce en esta aplicación: negrita, cursiva,
     * párrafos, imágenes y tablas.
     */
    public static function limpiar(string $html): string
    {
        $config = HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', implode(',', [
            'p', 'br',
            'strong', 'b', 'em', 'i',
            'img[src|alt]',
            'table', 'thead', 'tbody', 'tr', 'th', 'td',
        ]));
        $config->set('Cache.SerializerPath', storage_path('app/htmlpurifier-cache'));
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true]);

        $purificador = new HTMLPurifier($config);

        return $purificador->purify($html);
    }
}
