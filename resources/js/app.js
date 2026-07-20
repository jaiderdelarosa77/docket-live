import 'flowbite';
import { inicializarPuntos, manejarBloqueoRemoto, manejarLiberacionRemota } from './puntos';
import { inicializarFilas, manejarBloqueoRemotoFila, manejarLiberacionRemotaFila } from './filas';
import { conectarTiempoReal } from './tiempo-real';
import { inicializarAsistenteFlotante } from './asistente';
import { inicializarGeneracionWord } from './generar-word';
import { inicializarConfirmaciones } from './confirmar';
import { inicializarPresentacion } from './sala-presentacion';
import { haySinGuardarPendiente } from './http';

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('[data-bloque-seccion]')) {
        inicializarPuntos();
    }
    if (document.querySelector('[data-lista-filas]')) {
        inicializarFilas();
    }

    inicializarSelectorDeSesion();
    inicializarAsistenteFlotante();
    inicializarGeneracionWord();
    inicializarConfirmaciones();
    inicializarPresentacion();
    iniciarTiempoRealSiAplica();
});

/**
 * Selector de fecha de la barra de navegación histórica (ver
 * partials/_navegacion-sesiones.blade.php): cada <option> ya trae la URL
 * completa de esa sesión como value, así que solo hace falta navegar ahí.
 */
function inicializarSelectorDeSesion() {
    document.querySelectorAll('[data-accion="ir-a-sesion"]').forEach((select) => {
        select.addEventListener('change', () => {
            if (select.value) window.location.href = select.value;
        });
    });
}

/**
 * Si el foco está dentro de un punto o de una fila de tabla, o si queda algo
 * sin guardar, se considera que la persona está ocupada editando: no se le
 * debe interrumpir ni recargar nada por debajo.
 */
function estaEditandoAlgo() {
    const activo = document.activeElement;
    if (activo?.closest('[data-editor-contenido], [data-campo]')) {
        return true;
    }
    return haySinGuardarPendiente();
}

function iniciarTiempoRealSiAplica() {
    const contenedor = document.querySelector('[data-tiempo-real]');
    if (!contenedor) return;

    const sesionId = contenedor.dataset.sesionId;
    if (!sesionId) return;

    if (contenedor.dataset.vista === 'sala') {
        // La vista de sala es 100% de solo lectura: siempre es seguro recargar
        // sola para reflejar los cambios, sin riesgo de perder texto sin
        // guardar. Con un pequeño debounce por si llegan varios eventos juntos.
        let recargando = false;
        const recargar = () => {
            if (recargando) return;
            recargando = true;
            setTimeout(() => window.location.reload(), 1500);
        };

        conectarTiempoReal(sesionId, {
            contenidoCambio: recargar,
        });
        return;
    }

    // Formulario de captura: quien está editando algo no debe enterarse de
    // cambios ajenos ahora — los verá solos la próxima vez que mire (al
    // enfocar otro punto, o en una recarga posterior). Quien no está editando
    // nada en este momento sí puede refrescarse solo y en silencio, sin avisos
    // ni botones de por medio. Los bloqueos/liberaciones sí se reflejan en
    // vivo aparte porque son seguros (nunca sobrescriben texto sin guardar).
    let recargaProgramada = false;
    const recargarSiEstaLibre = () => {
        if (estaEditandoAlgo() || recargaProgramada) return;

        recargaProgramada = true;
        setTimeout(() => {
            recargaProgramada = false;
            if (estaEditandoAlgo()) return;
            window.location.reload();
        }, 1500);
    };

    conectarTiempoReal(sesionId, {
        contenidoCambio: recargarSiEstaLibre,
        puntoBloqueado: (evento) => {
            manejarBloqueoRemoto(evento);
            manejarBloqueoRemotoFila(evento);
        },
        puntoLiberado: (evento) => {
            manejarLiberacionRemota(evento);
            manejarLiberacionRemotaFila(evento);
        },
    });
}
