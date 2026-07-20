export function cabeceras() {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const base = { 'X-CSRF-TOKEN': token, Accept: 'application/json' };

    // Permite que el backend excluya a este mismo navegador al difundir un
    // evento (broadcast()->toOthers()) — así no me llega el aviso de "hay
    // cambios nuevos" por algo que yo mismo acabo de guardar.
    const socketId = window.Echo?.socketId?.();
    if (socketId) {
        base['X-Socket-ID'] = socketId;
    }

    return base;
}

export function cabecerasJson() {
    return { ...cabeceras(), 'Content-Type': 'application/json' };
}

export async function manejarError(respuesta) {
    let mensaje = 'Ocurrió un error inesperado.';
    try {
        const datos = await respuesta.json();
        mensaje = datos.message || mensaje;
    } catch (_error) {
        // sin cuerpo JSON, se deja el mensaje genérico
    }
    alert(mensaje);
}

const ESTADOS_ESTILO = {
    pendiente: { texto: 'Sin guardar', clase: 'text-gray-400' },
    guardando: { texto: 'Guardando...', clase: 'text-blue-500' },
    guardado: { texto: 'Guardado', clase: 'text-green-600' },
    error: { texto: 'No se pudo guardar', clase: 'text-red-600' },
};

/**
 * Aplica un estado visual (autoguardado) a un indicador `[data-estado-guardado]`.
 * `estado` es también el valor del atributo, así que se puede consultar con
 * selectores CSS (ver haySinGuardarPendiente).
 */
export function marcarEstadoGuardado(elemento, estado) {
    if (!elemento) return;
    elemento.dataset.estadoGuardado = estado;

    if (estado === 'idle') {
        elemento.textContent = '';
        elemento.className = 'text-xs italic';
        return;
    }

    const { texto, clase } = ESTADOS_ESTILO[estado] || { texto: '', clase: 'text-gray-400' };
    elemento.textContent = texto;
    elemento.className = `text-xs italic ${clase}`;
}

/**
 * Programa una función para correr un rato después de que el usuario deja de
 * escribir (autoguardado tipo Google Drive). Cada llamada reinicia el plazo.
 */
export function crearDebounce(fn, esperaMs = 2500) {
    let temporizador = null;

    const debounced = (...args) => {
        clearTimeout(temporizador);
        temporizador = setTimeout(() => fn(...args), esperaMs);
    };

    debounced.cancelar = () => clearTimeout(temporizador);
    debounced.ejecutarYa = (...args) => {
        clearTimeout(temporizador);
        return fn(...args);
    };

    return debounced;
}

export function haySinGuardarPendiente() {
    return document.querySelector(
        '[data-estado-guardado="pendiente"], [data-estado-guardado="guardando"], [data-estado-guardado="error"]',
    ) !== null;
}

export function recargarConConfirmacion() {
    if (haySinGuardarPendiente()) {
        const continuar = confirm(
            'Tienes cambios sin guardar en otro punto o fila. Si actualizas ahora, se perderán. ¿Quieres continuar?',
        );
        if (!continuar) return;
    }
    window.location.reload();
}
