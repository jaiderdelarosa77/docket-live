import { confirmarAccion } from './confirmar';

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
    pendiente: { texto: 'Sin guardar', clase: 'text-stone-400' },
    guardando: { texto: 'Guardando...', clase: 'text-amber-600' },
    guardado: { texto: 'Guardado', clase: 'text-teal-600' },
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
        actualizarIndicadorGlobal();
        return;
    }

    const { texto, clase } = ESTADOS_ESTILO[estado] || { texto: '', clase: 'text-gray-400' };
    elemento.textContent = texto;
    elemento.className = `text-xs italic ${clase}`;
    actualizarIndicadorGlobal();
}

const ESTILOS_GLOBAL = {
    guardado: { texto: 'Guardado', clase: 'text-teal-700 bg-teal-50' },
    pendiente: { texto: 'Cambios sin guardar', clase: 'text-amber-800 bg-amber-100' },
    guardando: { texto: 'Guardando…', clase: 'text-amber-800 bg-amber-100' },
    error: { texto: 'Error al guardar', clase: 'text-red-700 bg-red-50' },
};

/**
 * Resume en el badge de la barra superior [data-estado-guardado-global] el
 * peor estado entre TODOS los puntos/filas de la sesión — antes ese badge
 * decía "Guardado" siempre, sin importar si algo seguía sin guardarse abajo.
 * Se llama cada vez que marcarEstadoGuardado() toca cualquier indicador
 * local, así que se mantiene al día sin necesidad de un observer aparte.
 */
function actualizarIndicadorGlobal() {
    const global = document.querySelector('[data-estado-guardado-global]');
    if (!global) return;

    const estados = [...document.querySelectorAll('[data-estado-guardado]')].map((el) => el.dataset.estadoGuardado);

    let estado = 'guardado';
    if (estados.includes('error')) {
        estado = 'error';
    } else if (estados.includes('guardando')) {
        estado = 'guardando';
    } else if (estados.includes('pendiente')) {
        estado = 'pendiente';
    }

    const { texto, clase } = ESTILOS_GLOBAL[estado];
    global.textContent = texto;
    global.className = `badge badge-dot ${clase}`;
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

export async function recargarConConfirmacion() {
    if (haySinGuardarPendiente()) {
        const continuar = await confirmarAccion({
            titulo: 'Cambios sin guardar',
            mensaje: 'Tienes cambios sin guardar en otro punto o fila. Si actualizas ahora, se perderán. ¿Quieres continuar?',
            textoConfirmar: 'Actualizar de todas formas',
            peligroso: true,
        });
        if (!continuar) return;
    }
    window.location.reload();
}
