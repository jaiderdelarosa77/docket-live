import { cabeceras } from './http';

const INTERVALO_HEARTBEAT_MS = 10000;
const intervalosActivos = new Map();

export async function tomarBloqueo(puntoId) {
    const respuesta = await fetch(`/puntos/${puntoId}/bloqueo`, {
        method: 'POST',
        headers: cabeceras(),
    });

    if (!respuesta.ok) {
        const datos = await respuesta.json().catch(() => ({}));
        return { ok: false, mensaje: datos.message || 'No se pudo tomar el bloqueo.' };
    }

    // Se devuelven el contenido/versión (y las filas, si es un contenedor de
    // tabla) tal como están en el servidor en este instante: quien acaba de
    // tomar el bloqueo debe partir de ahí, no de lo último que su navegador
    // haya visto por WebSocket (esos eventos se pueden perder).
    const datos = await respuesta.json().catch(() => ({}));
    return {
        ok: true,
        contenidoHtml: datos.contenido_html ?? null,
        version: datos.version ?? null,
        filas: datos.filas ?? null,
    };
}

export function detenerHeartbeat(puntoId) {
    const intervalo = intervalosActivos.get(puntoId);
    if (intervalo) {
        clearInterval(intervalo);
        intervalosActivos.delete(puntoId);
    }
}

/**
 * Refresca el bloqueo cada pocos segundos mientras el usuario sigue con el
 * punto/fila abierto. Si en algún momento el refresco falla (alguien más lo
 * tomó, poco probable pero posible por una condición de carrera), avisa vía
 * el callback para que la interfaz se bloquee.
 */
export function iniciarHeartbeat(puntoId, alPerderBloqueo) {
    detenerHeartbeat(puntoId);

    const intervalo = setInterval(async () => {
        const resultado = await tomarBloqueo(puntoId);
        if (!resultado.ok) {
            detenerHeartbeat(puntoId);
            alPerderBloqueo?.(resultado.mensaje);
        }
    }, INTERVALO_HEARTBEAT_MS);

    intervalosActivos.set(puntoId, intervalo);
}

export function liberarBloqueo(puntoId) {
    detenerHeartbeat(puntoId);

    return fetch(`/puntos/${puntoId}/bloqueo`, {
        method: 'DELETE',
        headers: cabeceras(),
    }).catch(() => {
        // si falla el navegador ya se está yendo/perdió conexión; el bloqueo
        // igual expira solo a los 30s sin heartbeat.
    });
}
