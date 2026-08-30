<?php

namespace App\Http\Controllers;

use App\Support\Buscador;
use App\Support\Recuperador;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusquedaController extends Controller
{
    // innodb_ft_min_token_size por defecto es 3: una consulta más corta que
    // eso nunca podría matchear ningún término indexado.
    private const LONGITUD_MINIMA = 3;

    private const LIMITE_POR_TIPO = 50;

    private const LIMITE_RESULTADOS = 30;

    /**
     * Búsqueda transversal: no se filtra por seccion_despacho. La lectura ya
     * es abierta para todos los usuarios autenticados (ver sesiones/activa y
     * sala/mostrar, que muestran el contenido de todos los despachos sin
     * restricción) — seccion_despacho solo gobierna quién puede escribir.
     */
    public function index(Request $request): JsonResponse
    {
        $consulta = trim((string) $request->query('q', ''));

        if ($consulta === '' || mb_strlen($consulta) < self::LONGITUD_MINIMA) {
            return response()->json([
                'consulta' => $consulta,
                'resultados' => [],
                'demasiado_corta' => $consulta !== '',
            ]);
        }

        $resultados = Recuperador::buscar($consulta, self::LIMITE_POR_TIPO)
            ->take(self::LIMITE_RESULTADOS)
            ->map(fn (array $resultado) => $resultado + [
                'fragmento' => Buscador::fragmento($resultado['texto'], $consulta),
            ])
            ->values();

        return response()->json([
            'consulta' => $consulta,
            'resultados' => $resultados,
            'demasiado_corta' => false,
        ]);
    }
}
