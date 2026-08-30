<?php

namespace App\Http\Controllers;

use App\Models\Punto;
use App\Models\Seccion;
use App\Models\Sesion;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GeneracionWordController extends Controller
{
    public function generar(Sesion $sesion): BinaryFileResponse
    {
        $secciones = Seccion::orderBy('orden')->get();

        $payload = [
            'sesion' => [
                'fecha_sala' => $sesion->fecha_sala->toDateString(),
                'estado' => $sesion->estado,
            ],
            'secciones' => $secciones->map(fn ($seccion) => $seccion->tipo_contenido === 'texto_enriquecido'
                ? $this->construirSeccionTexto($sesion, $seccion)
                : $this->construirSeccionTabla($sesion, $seccion)
            )->all(),
        ];

        $directorio = storage_path('app/word-temporal');
        File::ensureDirectoryExists($directorio);

        $id = (string) Str::uuid();
        $rutaJson = "{$directorio}/{$id}.json";
        $rutaSalida = "{$directorio}/{$id}.docx";

        file_put_contents($rutaJson, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        $resultado = Process::timeout(60)->run([
            config('services.python.bin', 'python3'),
            base_path('scripts/generar_word.py'),
            $rutaJson,
            $rutaSalida,
            storage_path('app/public'),
        ]);

        @unlink($rutaJson);

        if (! $resultado->successful() || ! file_exists($rutaSalida)) {
            report(new \RuntimeException(
                'Fallo al generar el Word de la sesión '.$sesion->id.': '.$resultado->errorOutput()
            ));
            abort(500, 'No se pudo generar el documento Word. Intenta de nuevo o avisa al administrador.');
        }

        $nombreDescarga = 'sala-'.$sesion->fecha_sala->format('Y-m-d').'.docx';

        return response()->download($rutaSalida, $nombreDescarga)->deleteFileAfterSend(true);
    }

    private function construirSeccionTexto(Sesion $sesion, Seccion $seccion): array
    {
        $despachos = Punto::with(['despacho', 'filas' => fn ($query) => $query->orderBy('orden')])
            ->where('sesion_id', $sesion->id)
            ->where('seccion_id', $seccion->id)
            ->orderBy('despacho_id')
            ->orderBy('numero_orden')
            ->get()
            ->groupBy('despacho_id')
            ->map(function ($puntosDelDespacho) use ($seccion) {
                $despacho = $puntosDelDespacho->first()->despacho;

                return [
                    'nombre' => $despacho->nombre,
                    'color' => $despacho->colorPalabra(),
                    'puntos' => $puntosDelDespacho->map(fn ($punto) => [
                        'etiqueta' => $seccion->codigo.'.'.$punto->numero_orden,
                        'tipo_punto' => $punto->tipo_punto,
                        'contenido_html' => $punto->contenido_html,
                        // Solo aplica cuando tipo_punto = tabla_sierju: un punto de
                        // texto normal manda un arreglo vacío, sin usarlo.
                        'filas' => $punto->tipo_punto === 'tabla_sierju'
                            ? $punto->filas->map(fn ($fila) => ['datos' => $fila->datos])->values()
                            : [],
                    ])->values(),
                ];
            })
            ->values();

        return [
            'codigo' => $seccion->codigo,
            'titulo' => $seccion->titulo,
            'tipo_contenido' => $seccion->tipo_contenido,
            // Columnas de la mini-tabla SIERJU, para los puntos tipo_punto =
            // tabla_sierju que puedan aparecer mezclados en esta sección.
            'columnas_sierju' => collect(config('secciones_tabla.tabla_sierju.columnas'))
                ->map(fn ($columna) => ['clave' => $columna['clave'], 'etiqueta' => $columna['etiqueta']])
                ->values(),
            'despachos' => $despachos,
        ];
    }

    /**
     * Ya solo aplica a tabla_vigilancias (F.16): un Punto contenedor por
     * despacho. tabla_sierju dejó de ser un tipo_contenido de Seccion — ahora
     * es un tipo de Punto, mezclado dentro de las secciones de texto (ver
     * construirSeccionTexto).
     */
    private function construirSeccionTabla(Sesion $sesion, Seccion $seccion): array
    {
        $config = config('secciones_tabla.'.$seccion->tipo_contenido);

        $columnas = collect($config['columnas'])
            ->map(fn ($columna) => ['clave' => $columna['clave'], 'etiqueta' => $columna['etiqueta']]);

        if (isset($config['campo_decision'])) {
            $columnas->push([
                'clave' => $config['campo_decision']['clave'],
                'etiqueta' => $config['campo_decision']['etiqueta'],
            ]);
        }

        $puntos = Punto::with(['despacho', 'filas' => fn ($query) => $query->orderBy('orden')])
            ->where('sesion_id', $sesion->id)
            ->where('seccion_id', $seccion->id)
            ->get();

        $bloques = $puntos
            ->filter(fn ($punto) => $punto->filas->isNotEmpty())
            ->map(fn ($punto) => [
                'despacho' => $punto->despacho->nombre,
                'color' => $punto->despacho->colorPalabra(),
                'filas' => $punto->filas->map(fn ($fila) => ['datos' => $fila->datos])->values(),
            ])
            ->values();

        return [
            'codigo' => $seccion->codigo,
            'titulo' => $seccion->titulo,
            'tipo_contenido' => $seccion->tipo_contenido,
            'columnas' => $columnas->values(),
            'bloques' => $bloques,
        ];
    }
}
