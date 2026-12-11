<?php

namespace App\Support;

use App\Http\Resources\SeccionResource;
use App\Http\Resources\SesionResource;
use App\Models\Punto;
use App\Models\PuntoFila;
use Illuminate\Support\Collection;

/**
 * Retrieval FULLTEXT compartido: lo usa tanto el buscador (App\Http\Controllers\
 * BusquedaController) como el asistente RAG (App\Http\Controllers\Admin\
 * AsistenteController). Transversal a propósito — no filtra por
 * seccion_despacho, igual que la lectura normal de sesiones ya es abierta para
 * cualquier usuario autenticado.
 *
 * Cada resultado trae el texto completo (sin recortar ni resaltar) — cada
 * consumidor decide qué hacer con él: el buscador le saca un fragmento
 * resaltado (Buscador::fragmento), el asistente lo manda tal cual al prompt.
 */
class Recuperador
{
    public static function buscar(string $consulta, int $limitePorTipo = 50): Collection
    {
        return self::enPuntos($consulta, $limitePorTipo)
            ->merge(self::enFilas($consulta, $limitePorTipo))
            ->sortByDesc('relevancia')
            ->values();
    }

    private static function enPuntos(string $consulta, int $limite): Collection
    {
        $puntos = Punto::query()
            ->select('puntos.*')
            ->selectRaw('MATCH(contenido_texto) AGAINST(? IN NATURAL LANGUAGE MODE) as relevancia', [$consulta])
            ->whereRaw('MATCH(contenido_texto) AGAINST(? IN NATURAL LANGUAGE MODE)', [$consulta])
            ->with(['sesion', 'seccion'])
            ->orderByDesc('relevancia')
            ->limit($limite)
            ->get()
            ->filter(fn (Punto $punto) => $punto->sesion && $punto->seccion)
            ->map(fn (Punto $punto) => self::normalizar(
                (float) $punto->relevancia,
                $punto->sesion,
                $punto->seccion,
                (string) $punto->contenido_texto
            ));

        // Eloquent\Collection::map() conserva la clase Eloquent aunque el
        // resultado ya no sean modelos (normalizar() devuelve arrays planos);
        // su merge() en buscar() asume modelos y llama a getKey() en cada
        // item, que revienta contra un array. Se baja a Collection base aquí.
        return collect($puntos->all());
    }

    private static function enFilas(string $consulta, int $limite): Collection
    {
        $filas = PuntoFila::query()
            ->select('punto_filas.*')
            ->selectRaw('MATCH(datos_texto) AGAINST(? IN NATURAL LANGUAGE MODE) as relevancia', [$consulta])
            ->whereRaw('MATCH(datos_texto) AGAINST(? IN NATURAL LANGUAGE MODE)', [$consulta])
            ->with(['punto.sesion', 'punto.seccion'])
            ->orderByDesc('relevancia')
            ->limit($limite)
            ->get()
            ->filter(fn (PuntoFila $fila) => $fila->punto && $fila->punto->sesion && $fila->punto->seccion)
            ->map(fn (PuntoFila $fila) => self::normalizar(
                (float) $fila->relevancia,
                $fila->punto->sesion,
                $fila->punto->seccion,
                (string) $fila->datos_texto
            ));

        return collect($filas->all());
    }

    /**
     * $sesion/$seccion se devuelven envueltos en su Resource para que la
     * fecha/forma coincida con el resto de la API (ej. BusquedaController).
     * JsonResource delega los accesos de atributo al modelo subyacente, así
     * que AsistenteController::construirPrompt() puede seguir llamando
     * ->fecha_sala->translatedFormat(...) sobre el resultado sin cambios.
     */
    private static function normalizar(float $relevancia, $sesion, $seccion, string $texto): array
    {
        return [
            'relevancia' => $relevancia,
            'sesion' => SesionResource::make($sesion),
            'seccion' => SeccionResource::make($seccion),
            'texto' => $texto,
        ];
    }
}
