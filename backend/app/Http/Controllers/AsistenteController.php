<?php

namespace App\Http\Controllers;

use App\Support\Recuperador;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Asistente experimental de preguntas en lenguaje natural sobre el contenido
 * de las sesiones (RAG), corriendo 100% local vía Ollama — sin ninguna API
 * externa de pago. Disponible para cualquier usuario autenticado que el admin
 * haya habilitado (Usuario::asistente_habilitado, panel de usuarios). La
 * lectura de contenido ya es transversal en toda la app (ver
 * App\Support\Recuperador) — este permiso es solo sobre el acceso a la
 * pantalla del asistente en sí, no cambia qué secciones puede ver cada quien.
 */
class AsistenteController extends Controller
{
    private const MAX_FUENTES = 8;

    private const MAX_CARACTERES_POR_FUENTE = 600;

    public function preguntar(Request $request): JsonResponse
    {
        if (! $request->user()->puedeUsarAsistente()) {
            abort(403, 'Tu usuario no tiene habilitado el asistente de IA. Pide a un administrador que te lo habilite.');
        }

        $datos = $request->validate([
            'pregunta' => ['required', 'string', 'max:500'],
        ]);
        $pregunta = trim($datos['pregunta']);

        $fuentes = Recuperador::buscar($pregunta, 30)->take(self::MAX_FUENTES)->values();

        if ($fuentes->isEmpty()) {
            return response()->json([
                'respuesta' => null,
                'fuentes' => [],
                'error' => 'No encontré contenido relacionado con esa pregunta en las sesiones registradas.',
            ]);
        }

        try {
            $respuesta = $this->preguntarAOllama($this->construirPrompt($pregunta, $fuentes));
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'respuesta' => null,
                'fuentes' => $this->serializarFuentes($fuentes),
                'error' => 'No se pudo obtener respuesta del asistente local (¿está corriendo Ollama?). '
                    .'Las fuentes de abajo sí se encontraron, por si quieres revisarlas directamente.',
            ]);
        }

        return response()->json([
            'respuesta' => $respuesta,
            'fuentes' => $this->serializarFuentes($fuentes),
            'error' => null,
        ]);
    }

    private function serializarFuentes(Collection $fuentes): array
    {
        return $fuentes->values()->map(fn (array $fuente, int $indice) => [
            'numero' => $indice + 1,
            'fecha' => $fuente['sesion']->fecha_sala->translatedFormat('d/m/Y'),
            'sesion_id' => $fuente['sesion']->id,
            'seccion_id' => $fuente['seccion']->id,
            'seccion_codigo' => $fuente['seccion']->codigo,
            'seccion_titulo' => $fuente['seccion']->titulo,
        ])->all();
    }

    /**
     * Fuentes numeradas [Fuente N] con sesión/sección/texto, para que el
     * modelo cite de dónde sacó cada dato. La verificación real no depende de
     * que el modelo cite bien — la lista de fuentes se manda siempre en la
     * respuesta JSON, venga o no la cita correcta en el texto generado.
     */
    private function construirPrompt(string $pregunta, Collection $fuentes): string
    {
        $contexto = $fuentes->values()->map(function (array $fuente, int $indice) {
            $numero = $indice + 1;
            $fecha = $fuente['sesion']->fecha_sala->translatedFormat('d \d\e F \d\e Y');
            $seccion = $fuente['seccion']->codigo.' — '.$fuente['seccion']->titulo;
            $texto = Str::limit(trim(preg_replace('/\s+/u', ' ', $fuente['texto']) ?? $fuente['texto']), self::MAX_CARACTERES_POR_FUENTE);

            return "[Fuente {$numero}] Sesión del {$fecha} — {$seccion}:\n\"{$texto}\"";
        })->implode("\n\n");

        return <<<PROMPT
        Eres un asistente que responde preguntas sobre las sesiones de sala del Consejo Seccional de la Judicatura de Bogotá, basándote ÚNICAMENTE en los fragmentos de contexto de abajo.

        Reglas:
        - Responde en español, de forma breve y directa.
        - Cada afirmación debe citar la fuente entre corchetes, así: [Fuente 1], [Fuente 2].
        - Si la información no está en el contexto, dilo explícitamente — no inventes ni completes con conocimiento externo.

        Contexto:
        {$contexto}

        Pregunta: {$pregunta}
        PROMPT;
    }

    private function preguntarAOllama(string $prompt): string
    {
        $respuesta = Http::timeout((int) config('services.ollama.timeout'))
            ->post(config('services.ollama.url').'/api/generate', [
                'model' => config('services.ollama.modelo_chat'),
                'prompt' => $prompt,
                'stream' => false,
                // qwen3 "piensa" en voz alta antes de responder por defecto —
                // no aporta nada para citar fuentes y en este servidor sin
                // GPU cuesta bastante latencia extra. Se desactiva.
                'think' => false,
            ]);

        $respuesta->throw();

        $texto = trim((string) $respuesta->json('response', ''));

        if ($texto === '') {
            throw new \RuntimeException('Ollama devolvió una respuesta vacía.');
        }

        return $texto;
    }
}
