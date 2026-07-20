{{--
    Burbuja de chat flotante — asistente experimental (RAG local vía Ollama).
    Compartido entre layouts/app.blade.php y sala/mostrar.blade.php (que es un
    documento HTML aparte, no extiende layouts.app). Una sola pregunta/respuesta
    visible a la vez, sin historial — ver resources/js/asistente.js.
--}}
<div data-asistente-flotante>
    <button type="button" data-accion="alternar-asistente"
        class="fixed bottom-5 right-5 z-40 w-14 h-14 rounded-full bg-blue-600 hover:bg-blue-700 text-white shadow-lg flex items-center justify-center text-2xl"
        aria-label="Abrir asistente de sesiones" title="Asistente de sesiones (beta)">
        💬
    </button>

    <div data-panel-asistente
        class="hidden fixed bottom-24 right-5 z-40 w-96 max-w-[calc(100vw-2.5rem)] max-h-[70vh] bg-white border border-gray-200 rounded-lg shadow-xl flex flex-col">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 flex-shrink-0">
            <span class="text-sm font-semibold text-gray-800">
                Asistente de sesiones <span class="text-xs font-normal text-gray-400">(beta)</span>
            </span>
            <div class="flex items-center gap-3">
                <button type="button" data-accion="limpiar-asistente" class="text-xs text-gray-400 hover:text-gray-600">
                    Borrar chat
                </button>
                <button type="button" data-accion="cerrar-asistente" class="text-gray-400 hover:text-gray-600 text-lg leading-none">
                    &times;
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-3" data-resultado-asistente>
            <p class="text-xs text-gray-500">
                Responde en base al contenido guardado de las sesiones, usando un modelo local (no sale a internet).
                Puede tardar hasta un minuto — no hay GPU en este servidor. Verifica siempre las fuentes citadas
                antes de confiar en la respuesta.
            </p>
        </div>

        <form data-accion="formulario-asistente" class="flex gap-2 p-3 border-t border-gray-200 flex-shrink-0">
            @csrf
            <input type="text" name="pregunta" placeholder="Escribe tu pregunta..." maxlength="500" required
                class="flex-1 text-sm border border-gray-300 rounded-lg px-3 py-2">
            <button type="submit" data-accion="enviar-pregunta-asistente"
                class="text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg px-3 py-2 disabled:opacity-50 whitespace-nowrap">
                Enviar
            </button>
        </form>
    </div>
</div>
