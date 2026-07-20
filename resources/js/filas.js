import { cabecerasJson, manejarError, marcarEstadoGuardado, crearDebounce, recargarConConfirmacion } from './http';
import { tomarBloqueo, iniciarHeartbeat, liberarBloqueo } from './bloqueo';
import { confirmarAccion } from './confirmar';

const ESPERA_AUTOGUARDADO_MS = 2500;

const CLASES_OCUPADO = ['text-amber-800', 'bg-amber-100'];
const CLASES_LIBERADO = ['text-teal-700', 'bg-teal-50'];

function actualizarVisibilidadTabla(contenedor) {
    const tbody = contenedor.querySelector('[data-lista-filas]');
    const wrapper = contenedor.querySelector('[data-tabla-wrapper]');
    const mensaje = contenedor.querySelector('[data-mensaje-vacio]');
    const tieneFilas = tbody.querySelector('[data-fila]') !== null;
    wrapper?.classList.toggle('hidden', !tieneFilas);
    mensaje?.classList.toggle('hidden', tieneFilas);
}

function recolectarDatos(fila) {
    const datos = {};
    fila.querySelectorAll('[data-campo]').forEach((campo) => {
        datos[campo.dataset.campo] = campo.value;
    });
    return datos;
}

// Igual que guardarPunto en puntos.js: si ya hay un guardado en curso para
// esta fila, se devuelve esa misma promesa en vez de ignorar la llamada — así
// quien necesite saber cuándo termina de verdad (el desenfoque de la tabla)
// puede esperarlo, en vez de asumir que "no está pendiente" ya significa que
// no hay nada corriendo.
function guardarFila(fila) {
    if (fila._guardando) {
        return fila._guardadoPromesa;
    }

    fila._guardando = true;
    fila._guardadoPromesa = ejecutarGuardadoFila(fila).finally(() => {
        fila._guardando = false;
    });

    return fila._guardadoPromesa;
}

async function ejecutarGuardadoFila(fila) {
    const indicador = fila.querySelector('[data-estado-guardado]');
    marcarEstadoGuardado(indicador, 'guardando');

    try {
        const respuesta = await fetch(`/filas/${fila.dataset.filaId}`, {
            method: 'PUT',
            headers: cabecerasJson(),
            body: JSON.stringify({ datos: recolectarDatos(fila) }),
        });

        if (!respuesta.ok) {
            marcarEstadoGuardado(indicador, 'error');
            return;
        }

        marcarEstadoGuardado(indicador, 'guardado');
        setTimeout(() => {
            if (indicador.dataset.estadoGuardado === 'guardado') {
                marcarEstadoGuardado(indicador, 'idle');
            }
        }, 2000);
    } catch (_error) {
        marcarEstadoGuardado(indicador, 'error');
    }
}

async function eliminarFila(fila) {
    const confirmado = await confirmarAccion({
        titulo: 'Eliminar fila',
        mensaje: '¿Eliminar esta fila? Esta acción no se puede deshacer.',
        textoConfirmar: 'Eliminar',
        peligroso: true,
    });
    if (!confirmado) {
        return;
    }

    const contenedor = fila.closest('[data-tabla-contenedor]');
    fila._autoguardar?.cancelar();

    const respuesta = await fetch(`/filas/${fila.dataset.filaId}`, {
        method: 'DELETE',
        headers: cabecerasJson(),
    });

    if (!respuesta.ok) {
        await manejarError(respuesta);
        return;
    }

    fila.remove();
    actualizarVisibilidadTabla(contenedor);
}

function montarFila(fila) {
    fila._autoguardar = crearDebounce(guardarFila, ESPERA_AUTOGUARDADO_MS);
    marcarEstadoGuardado(fila.querySelector('[data-estado-guardado]'), 'idle');

    fila.querySelectorAll('[data-campo]').forEach((campo) => {
        campo.addEventListener('input', () => {
            marcarEstadoGuardado(fila.querySelector('[data-estado-guardado]'), 'pendiente');
            fila._autoguardar(fila);
        });
    });

    fila.querySelector('[data-accion="eliminar-fila"]')?.addEventListener('click', () => eliminarFila(fila));
}

async function agregarFila(boton) {
    // Vigilancias (F.16) manda seccion_id (contenedor por despacho, perezoso);
    // un punto SIERJU dentro de una sección de texto manda punto_id directo,
    // porque el Punto ya existe desde que se agregó a la lista numerada.
    const seccionId = boton.dataset.seccionId;
    const puntoId = boton.dataset.puntoId;
    const contenedor = boton.closest('[data-tabla-contenedor]');
    const tbody = contenedor.querySelector('[data-lista-filas]');
    const plantilla = contenedor.querySelector('[data-plantilla-fila]');

    boton.disabled = true;
    try {
        const url = seccionId ? `/secciones/${seccionId}/filas` : `/puntos/${puntoId}/filas`;
        const respuesta = await fetch(url, {
            method: 'POST',
            headers: cabecerasJson(),
        });

        if (!respuesta.ok) {
            await manejarError(respuesta);
            return;
        }

        const { fila } = await respuesta.json();

        // La primera fila de un contenedor lo crea de paso en el servidor; el
        // tbody todavía no sabía su id (no había nada que bloquear hasta ahora).
        tbody.dataset.puntoId = fila.punto_id;

        const nuevaFila = plantilla.content.querySelector('[data-fila]').cloneNode(true);
        nuevaFila.dataset.filaId = fila.id;
        tbody.appendChild(nuevaFila);
        montarFila(nuevaFila);
        actualizarVisibilidadTabla(contenedor);
        nuevaFila.querySelector('[data-campo]')?.focus();
    } finally {
        boton.disabled = false;
    }
}

function elementoDespuesDe(contenedor, y) {
    const elementos = [...contenedor.querySelectorAll('[data-fila]:not(.opacity-50)')];

    return elementos.reduce(
        (masCercano, elemento) => {
            const caja = elemento.getBoundingClientRect();
            const distancia = y - caja.top - caja.height / 2;
            if (distancia < 0 && distancia > masCercano.distancia) {
                return { distancia, elemento };
            }
            return masCercano;
        },
        { distancia: Number.NEGATIVE_INFINITY, elemento: null },
    ).elemento;
}

async function confirmarReordenamiento(tbody) {
    const seccionId = tbody.dataset.seccionId;
    const puntoId = tbody.dataset.puntoId;
    const ids = [...tbody.querySelectorAll('[data-fila]')]
        .map((el) => Number(el.dataset.filaId))
        .filter((id) => Number.isInteger(id) && id > 0);

    if (ids.length === 0) return;

    const url = seccionId ? `/secciones/${seccionId}/filas/reordenar` : `/puntos/${puntoId}/filas/reordenar`;
    const respuesta = await fetch(url, {
        method: 'PATCH',
        headers: cabecerasJson(),
        body: JSON.stringify({ orden: ids }),
    });

    if (!respuesta.ok) {
        await manejarError(respuesta);
        window.location.reload();
    }
}

/**
 * Aviso de bloqueo dinámico para el contenedor de tabla completo: amarillo
 * mientras alguien más lo tiene ocupado, verde apenas se libera. Ver la
 * versión gemela en puntos.js (mismo criterio de colores y de botón).
 */
function actualizarBannerTabla(puntoId, mensaje, mostrar, tipo = 'ocupado') {
    const banner = document.querySelector(`[data-mensaje-bloqueo-tabla][data-punto-id="${puntoId}"]`);
    if (!banner) return;

    const texto = banner.querySelector('[data-texto-bloqueo]');
    if (texto) texto.textContent = mensaje;

    if (mostrar) {
        banner.classList.remove(...CLASES_OCUPADO, ...CLASES_LIBERADO);
        banner.classList.add(...(tipo === 'liberado' ? CLASES_LIBERADO : CLASES_OCUPADO));
        banner.dataset.estadoBloqueo = tipo;
    }
    banner.classList.toggle('hidden', !mostrar);

    const boton = banner.querySelector('[data-accion="actualizar-pagina"]');
    if (boton) boton.textContent = tipo === 'liberado' ? 'Actualizar' : 'Reintentar';
}

/**
 * Igual que en puntos.js: al tomar el bloqueo con éxito, el servidor devuelve
 * los datos de las filas tal como están en ese instante, por si el navegador
 * se perdió el evento de WebSocket de una liberación anterior. Solo actualiza
 * filas que ya conoce (una fila nueva de otro despacho se verá en la próxima
 * recarga); no toca un campo si el valor ya coincide, para no interrumpir si
 * la persona ya estaba escribiendo justo ahí.
 */
function sincronizarFilasDesdeServidor(tbody, filas) {
    if (!filas) return;

    filas.forEach((filaServidor) => {
        const fila = tbody.querySelector(`[data-fila][data-fila-id="${filaServidor.id}"]`);
        if (!fila) return;

        fila.querySelectorAll('[data-campo]').forEach((campo) => {
            const valorServidor = filaServidor.datos?.[campo.dataset.campo] ?? '';
            if (campo.value !== valorServidor && document.activeElement !== campo) {
                campo.value = valorServidor;
            }
        });
    });
}

function activarBloqueoLocalTabla(tbody) {
    const puntoId = tbody.dataset.puntoId;
    tbody._bloqueoActivo = true;
    actualizarBannerTabla(puntoId, '', false);
    alternarInputsTabla(tbody, false);

    iniciarHeartbeat(puntoId, (mensaje) => {
        tbody._bloqueoActivo = false;
        actualizarBannerTabla(puntoId, mensaje, true, 'ocupado');
        alternarInputsTabla(tbody, true);
    });
}

async function manejarEnfoqueTabla(tbody) {
    const puntoId = tbody.dataset.puntoId;
    if (!puntoId || tbody._bloqueoActivo) return;

    const resultado = await tomarBloqueo(puntoId);

    if (!resultado.ok) {
        actualizarBannerTabla(puntoId, resultado.mensaje, true, 'ocupado');
        alternarInputsTabla(tbody, true);
        return;
    }

    sincronizarFilasDesdeServidor(tbody, resultado.filas);
    activarBloqueoLocalTabla(tbody);
}

/**
 * Clic en "Reintentar"/"Actualizar" del banner de la tabla — igual que
 * reintentarBloqueo() en puntos.js: intenta tomar el bloqueo; si la otra
 * persona lo sigue teniendo, se queda/vuelve amarillo con el mensaje al día;
 * si lo logra, deja escribir de una vez sin recargar la página.
 */
async function reintentarBloqueoTabla(tbody) {
    const puntoId = tbody.dataset.puntoId;
    const hayInputsEditables = tbody.querySelector('[data-campo]') !== null;
    const banner = document.querySelector(`[data-mensaje-bloqueo-tabla][data-punto-id="${puntoId}"]`);
    const boton = banner?.querySelector('[data-accion="actualizar-pagina"]');
    if (boton) boton.disabled = true;

    try {
        if (!hayInputsEditables) {
            // Esta tabla se renderizó de solo lectura desde el inicio (ya estaba
            // bloqueada al cargar), así que no hay campos que activar en vivo.
            await recargarConConfirmacion();
            return;
        }

        const resultado = await tomarBloqueo(puntoId);

        if (!resultado.ok) {
            actualizarBannerTabla(puntoId, resultado.mensaje, true, 'ocupado');
            return;
        }

        sincronizarFilasDesdeServidor(tbody, resultado.filas);
        activarBloqueoLocalTabla(tbody);
        tbody.querySelector('[data-campo]')?.focus();
    } finally {
        if (boton) boton.disabled = false;
    }
}

async function manejarDesenfoqueTabla(tbody) {
    if (!tbody._bloqueoActivo || !tbody.dataset.puntoId) return;

    // Igual que con los puntos: si queda algún campo con autoguardado pendiente
    // en este contenedor, se manda ya antes de soltar el bloqueo. Y si alguno
    // ya estaba "guardando" (el temporizador disparó justo antes del blur), se
    // espera esa misma promesa en vez de soltar el bloqueo con algo en el aire.
    const filas = [...tbody.querySelectorAll('[data-fila]')];
    const espera = filas
        .map((fila) => {
            if (fila.dataset.estadoGuardado === 'pendiente') {
                return fila._autoguardar.ejecutarYa(fila);
            }
            if (fila._guardando) {
                return fila._guardadoPromesa;
            }
            return null;
        })
        .filter(Boolean);

    await Promise.all(espera);

    tbody._bloqueoActivo = false;
    await liberarBloqueo(tbody.dataset.puntoId);
}

/**
 * Igual que encolar() en puntos.js: serializa enfoque/desenfoque/reintento
 * por tbody, para que un enfocar-desenfocar-enfocar muy rápido no mande un
 * tomar-bloqueo y un soltar-bloqueo casi al mismo tiempo sin garantía de
 * orden en las respuestas del servidor.
 */
function encolar(tbody, tarea) {
    const previa = tbody._colaBloqueo || Promise.resolve();
    const actual = previa.then(tarea, tarea);
    tbody._colaBloqueo = actual.catch(() => {});
    return actual;
}

function activarBloqueoPorFoco(tbody) {
    tbody.addEventListener('focusin', (evento) => {
        if (evento.target.closest('[data-campo]')) {
            encolar(tbody, () => manejarEnfoqueTabla(tbody));
        }
    });

    tbody.addEventListener('focusout', () => {
        // Si el nuevo foco sigue dentro del mismo tbody (ej. saltar de un campo a
        // otro de la misma fila, o a otra fila), no se libera todavía.
        setTimeout(() => {
            if (!tbody.contains(document.activeElement)) {
                encolar(tbody, () => manejarDesenfoqueTabla(tbody));
            }
        }, 0);
    });
}

function activarArrastreYSuelte(tbody) {
    tbody.addEventListener('dragstart', (evento) => {
        const grip = evento.target.closest('[data-grip]');
        if (!grip) {
            evento.preventDefault();
            return;
        }
        const fila = grip.closest('[data-fila]');
        fila.classList.add('opacity-50');
        evento.dataTransfer.setData('text/plain', fila.dataset.filaId);
        evento.dataTransfer.effectAllowed = 'move';
    });

    tbody.addEventListener('dragend', (evento) => {
        evento.target.closest('[data-fila]')?.classList.remove('opacity-50');
    });

    tbody.addEventListener('dragover', (evento) => {
        evento.preventDefault();
        const arrastrada = tbody.querySelector('.opacity-50');
        if (!arrastrada) return;

        const despuesDe = elementoDespuesDe(tbody, evento.clientY);
        if (despuesDe == null) {
            tbody.appendChild(arrastrada);
        } else {
            tbody.insertBefore(arrastrada, despuesDe);
        }
    });

    tbody.addEventListener('drop', (evento) => {
        evento.preventDefault();
        confirmarReordenamiento(tbody);
    });
}

function alternarInputsTabla(tbody, deshabilitar) {
    tbody.querySelectorAll('[data-campo], [data-accion="eliminar-fila"]').forEach((el) => {
        el.disabled = deshabilitar;
    });
    tbody.querySelectorAll('[data-grip]').forEach((el) => {
        el.setAttribute('draggable', deshabilitar ? 'false' : 'true');
    });

    // "Agregar fila" también toca este mismo contenedor bloqueado, así que se
    // deshabilita igual — si no, se podía seguir agregando filas mientras el
    // resto de la tabla estaba visiblemente bloqueada (inconsistente, y el
    // backend ahora también lo rechaza).
    const botonAgregar = tbody.closest('[data-tabla-contenedor]')?.querySelector('[data-accion="agregar-fila"]');
    if (botonAgregar) botonAgregar.disabled = deshabilitar;
}

/**
 * El bloqueo de una sección de tabla es por contenedor completo (ver
 * PuntoFilaController), no por fila — así que al llegar un bloqueo remoto se
 * deshabilita todo el tbody correspondiente, no una fila puntual.
 */
export function manejarBloqueoRemotoFila({ punto_id: puntoId, bloqueado_por_nombre: nombre }) {
    const tbody = document.querySelector(`[data-lista-filas][data-punto-id="${puntoId}"]`);
    if (!tbody || tbody._bloqueoActivo) return;

    actualizarBannerTabla(puntoId, `${nombre} está editando esta tabla ahora mismo.`, true, 'ocupado');
    alternarInputsTabla(tbody, true);
}

export function manejarLiberacionRemotaFila({ punto_id: puntoId }) {
    const tbody = document.querySelector(`[data-lista-filas][data-punto-id="${puntoId}"]`);
    if (!tbody) return;

    if (tbody._bloqueoActivo) return;

    const hayInputsEditables = tbody.querySelector('[data-campo]') !== null;

    // Igual que con los puntos: se avisa en verde que ya quedó libre, pero no
    // se reactiva solo — hay que hacer clic para entrar.
    actualizarBannerTabla(
        puntoId,
        hayInputsEditables ? 'Ya está libre — haz clic para editar.' : 'Ya está libre — actualiza la página para poder editar.',
        true,
        'liberado',
    );
}

function inicializarTablaFilas(tbody) {
    tbody.querySelectorAll('[data-fila]').forEach((fila) => montarFila(fila));
    activarArrastreYSuelte(tbody);
    activarBloqueoPorFoco(tbody);
}

function inicializarBotonAgregarFila(boton) {
    boton.addEventListener('click', (evento) => agregarFila(evento.currentTarget));
}

function inicializarBannerBloqueoTabla(banner) {
    const puntoId = banner.dataset.puntoId;
    banner.querySelector('[data-accion="actualizar-pagina"]')?.addEventListener('click', () => {
        const tbody = document.querySelector(`[data-lista-filas][data-punto-id="${puntoId}"]`);
        if (tbody) {
            encolar(tbody, () => reintentarBloqueoTabla(tbody));
        } else {
            recargarConConfirmacion();
        }
    });
}

/**
 * Wiring completo de un punto SIERJU agregado en vivo (sin recargar la
 * página): su tabla de filas, el botón de "agregar fila" y el banner de
 * bloqueo — lo mismo que inicializarFilas() hace para todo lo que ya viene
 * renderizado en el HTML inicial.
 */
export function inicializarPuntoSierju(card) {
    const tbody = card.querySelector('[data-lista-filas]');
    if (tbody) inicializarTablaFilas(tbody);

    card.querySelectorAll('[data-accion="agregar-fila"]').forEach(inicializarBotonAgregarFila);
    card.querySelectorAll('[data-mensaje-bloqueo-tabla]').forEach(inicializarBannerBloqueoTabla);
}

export function inicializarFilas() {
    document.querySelectorAll('[data-lista-filas]').forEach(inicializarTablaFilas);
    document.querySelectorAll('[data-accion="agregar-fila"]').forEach(inicializarBotonAgregarFila);
    document.querySelectorAll('[data-mensaje-bloqueo-tabla]').forEach(inicializarBannerBloqueoTabla);
}
