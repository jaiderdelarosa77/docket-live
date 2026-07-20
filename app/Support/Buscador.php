<?php

namespace App\Support;

class Buscador
{
    /**
     * Ventana de texto alrededor de la primera coincidencia de la consulta,
     * con los términos resaltados en <mark> — MySQL FULLTEXT no trae una
     * función de "headline" como Postgres, así que esto se resuelve en PHP
     * sobre la columna de texto plano ya indexada (contenido_texto /
     * datos_texto).
     */
    public static function fragmento(string $texto, string $consulta, int $ventana = 150): string
    {
        $texto = trim(preg_replace('/\s+/u', ' ', $texto) ?? $texto);
        $terminos = self::terminosDe($consulta);

        if ($texto === '') {
            return '';
        }

        $posicion = self::primeraCoincidencia($texto, $terminos);

        if ($posicion === null) {
            $recorte = mb_substr($texto, 0, $ventana);

            return e($recorte).(mb_strlen($texto) > $ventana ? '…' : '');
        }

        $inicio = max(0, $posicion - intdiv($ventana, 3));
        $recorte = mb_substr($texto, $inicio, $ventana);

        $prefijo = $inicio > 0 ? '…' : '';
        $sufijo = ($inicio + mb_strlen($recorte)) < mb_strlen($texto) ? '…' : '';

        return $prefijo.self::resaltar($recorte, $terminos).$sufijo;
    }

    /**
     * Palabras de la consulta a resaltar. Se ignoran las de 1 letra (ruido
     * visual) — no tiene relación con innodb_ft_min_token_size, que ya filtró
     * qué es indexable/buscable antes de llegar aquí.
     */
    private static function terminosDe(string $consulta): array
    {
        $palabras = preg_split('/\s+/u', trim($consulta), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return collect($palabras)
            ->filter(fn ($palabra) => mb_strlen($palabra) >= 2)
            ->unique()
            ->values()
            ->all();
    }

    private static function primeraCoincidencia(string $texto, array $terminos): ?int
    {
        $posicion = null;

        foreach ($terminos as $termino) {
            $encontrada = mb_stripos($texto, $termino);
            if ($encontrada !== false && ($posicion === null || $encontrada < $posicion)) {
                $posicion = $encontrada;
            }
        }

        return $posicion;
    }

    /**
     * Escapa primero cada pedazo del texto y recién después envuelve las
     * coincidencias en <mark> — nunca al revés, para no abrir la puerta a que
     * el propio contenido inyecte HTML a través del resaltado.
     */
    private static function resaltar(string $fragmento, array $terminos): string
    {
        if (empty($terminos)) {
            return e($fragmento);
        }

        $patron = '/('.implode('|', array_map(fn ($t) => preg_quote($t, '/'), $terminos)).')/iu';
        $piezas = preg_split($patron, $fragmento, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($piezas === false) {
            return e($fragmento);
        }

        return collect($piezas)
            ->map(fn ($pieza, $indice) => $indice % 2 === 1
                ? '<mark class="bg-amber-200 text-stone-900 rounded px-0.5">'.e($pieza).'</mark>'
                : e($pieza))
            ->implode('');
    }
}
