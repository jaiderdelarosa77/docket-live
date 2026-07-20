{{--
    Burbuja de chat flotante — asistente experimental (RAG local vía Ollama).
    Compartido entre layouts/app.blade.php y sala/mostrar.blade.php (que es un
    documento HTML aparte, no extiende layouts.app). Una sola pregunta/respuesta
    visible a la vez, sin historial — ver resources/js/asistente.js.
--}}
<div data-asistente-flotante>
    <button type="button" data-accion="alternar-asistente"
        class="fixed bottom-5 right-5 z-40 w-14 h-14 rounded-full bg-amber-700 hover:bg-amber-800 text-amber-50 shadow-lg shadow-amber-900/25 flex items-center justify-center transition-colors"
        aria-label="Abrir asistente de sesiones" title="Asistente de sesiones (beta)">
        <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3a9 9 0 0 0-9 9c0 1.6.43 3.1 1.18 4.4L3 21l4.8-1.15A9 9 0 1 0 12 3Z"/>
            <path d="M8.5 10.5h.01M12 10.5h.01M15.5 10.5h.01"/>
        </svg>
    </button>

    <div data-panel-asistente
        class="hidden fixed bottom-24 right-5 z-40 w-96 max-w-[calc(100vw-2.5rem)] max-h-[70vh] card flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-stone-200 bg-stone-50/60 flex-shrink-0">
            <span class="text-sm font-semibold text-stone-800 font-display">
                Asistente de sesiones <span class="text-xs font-normal text-stone-400">(beta)</span>
            </span>
            <div class="flex items-center gap-3">
                <button type="button" data-accion="limpiar-asistente" class="text-xs text-stone-400 hover:text-stone-600 transition-colors">
                    Borrar chat
                </button>
                <button type="button" data-accion="cerrar-asistente" class="text-stone-400 hover:text-stone-600 transition-colors">
                    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-3" data-resultado-asistente>
            <p class="text-xs text-stone-500">
                Responde en base al contenido guardado de las sesiones, usando un modelo local (no sale a internet).
                Puede tardar un rato — no hay GPU en este servidor, así que el reloj de abajo es la referencia real,
                no una promesa fija. Verifica siempre las fuentes citadas antes de confiar en la respuesta.
            </p>
        </div>

        <form data-accion="formulario-asistente" class="flex gap-2 p-3 border-t border-stone-200 flex-shrink-0">
            @csrf
            <input type="text" name="pregunta" placeholder="Escribe tu pregunta…" maxlength="500" required
                class="input flex-1">
            <button type="submit" data-accion="enviar-pregunta-asistente" class="btn btn-primary btn-md">
                Enviar
            </button>
        </form>
    </div>
</div>
