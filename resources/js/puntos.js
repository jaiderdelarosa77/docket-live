import { crearEditorPunto, insertarImagenDesdeArchivo, insertarTabla } from './editor-punto';
import { cabecerasJson, manejarError, marcarEstadoGuardado, crearDebounce, recargarConConfirmacion } from './http';
import { tomarBloqueo, iniciarHeartbeat, detenerHeartbeat, liberarBloqueo } from './bloqueo';
import { inicializarPuntoSierju } from './filas';
import { confirmarAccion } from './confirmar';

const ESPERA_AUTOGUARDADO_MS = 2500;

const CLASES_OCUPADO = ['text-amber-800', 'bg-amber-100'];
const CLASES_LIBERADO = ['text-teal-700', 'bg-teal-50'];

/**
 * Encola una tarea de bloqueo/enfoque para que corran de a una, en orden, por
 * tarjeta — nunca superpuestas. Sin esto, un enfocar-desenfocar-enfocar muy
 * rápido (o un clic que "rebota" foco) puede mandar un tomar-bloqueo y un
 * soltar-bloqueo casi al mismo tiempo, y no hay garantía de en qué orden le
 * responde el servidor: la versión que quedaba en el navegador después podía
 * terminar atrasada respecto a la real, y el siguiente guardado chocaba con
 * un conflicto que en realidad no existía.
 */
function encolar(card, tarea) {
    const previa = card._colaBloqueo || Promise.resolve();
    const actual = previa.then(tarea, tarea);
    card._colaBloqueo = actual.catch(() => {});
    return actual;
}

function actualizarMensajeVacio(bloque) {
    const lista = bloque.querySelector('[data-lista-puntos]');
    const mensaje = bloque.querySelector('[data-mensaje-vacio]');
    const tienePuntos = lista.querySelector('[data-punto]') !== null;
    mensaje?.classList.toggle('hidden', tienePuntos);
}

function actualizarEtiquetas(lista, puntos) {
    puntos.forEach((punto) => {
        const card = lista.querySelector(`[data-punto-id="${punto.id}"]`);
        const etiqueta = card?.querySelector('[data-etiqueta]');
        if (etiqueta) {
            etiqueta.textContent = punto.etiqueta;
        }
    });
}

/**
 * Aviso de bloqueo dinámico: amarillo mientras alguien más lo tiene ocupado,
 * verde apenas se libera. El botón de adentro sirve tanto para reintentar
 * (mientras está amarillo) como para entrar a editar (cuando ya está verde).
 */
function mostrarAvisoBloqueo(card, mensaje, tipo = 'ocupado') {
    const aviso = card.querySelector('[data-mensaje-bloqueo]');
    if (!aviso) return;

    const texto = aviso.querySelector('[data-texto-bloqueo]');
    if (texto) texto.textContent = mensaje;

    aviso.classList.remove(...CLASES_OCUPADO, ...CLASES_LIBERADO);
    aviso.classList.add(...(tipo === 'liberado' ? CLASES_LIBERADO : CLASES_OCUPADO));
    aviso.dataset.estadoBloqueo = tipo;
    aviso.classList.remove('hidden');

    const boton = aviso.querySelector('[data-accion="actualizar-pagina"]');
    if (boton) boton.textContent = tipo === 'liberado' ? 'Actualizar' : 'Reintentar';
}

function ocultarAvisoBloqueo(card) {
    card.querySelector('[data-mensaje-bloqueo]')?.classList.add('hidden');
}

/**
 * No solo desactiva el editor (que ya impedía escribir): mientras alguien más
 * lo tiene, se oculta del todo la barra de herramientas y el área editable, y
 * se muestra en su lugar una vista de solo lectura con el contenido actual —
 * nada de dejar la caja de edición visible-pero-deshabilitada. Vuelve a
 * aparecer solo cuando la persona misma logra tomar el bloqueo (clic en
 * "Actualizar" con éxito), nunca sola.
 */
function bloquearInteraccionCard(card, bloqueado) {
    card._editor?.setEditable(!bloqueado);

    card.querySelectorAll('[data-cmd], [data-accion="eliminar-punto"]').forEach((el) => {
        el.disabled = bloqueado;
    });

    const toolbar = card.querySelector('[data-toolbar]');
    const editorEl = card.querySelector('[data-editor-contenido]');
    const soloLectura = card.querySelector('[data-contenido-solo-lectura]');

    if (bloqueado && soloLectura && card._editor) {
        soloLectura.innerHTML = card._editor.getHTML();
    }

    toolbar?.classList.toggle('hidden', bloqueado);
    editorEl?.classList.toggle('hidden', bloqueado);
    soloLectura?.classList.toggle('hidden', !bloqueado);

    const grip = card.querySelector('[data-grip]');
    grip?.setAttribute('draggable', bloqueado ? 'false' : 'true');
}

/**
 * El resaltado ámbar de "estás editando esto" no depende del foco real del
 * navegador: se mantiene puesto aunque la persona haga clic fuera, hasta que
 * de verdad se termine de guardar y soltar el bloqueo (ver manejarDesenfoque)
 * — así no da la impresión de que "ya se deseleccionó" antes de tiempo.
 */
function alternarAnilloEdicion(card, activo) {
    const elementoEditor = card._editor?.view?.dom;
    elementoEditor?.classList.toggle('ring-2', activo);
    elementoEditor?.classList.toggle('ring-amber-300/60', activo);
}

function activarBloqueoLocal(card) {
    const puntoId = card.dataset.puntoId;
    card._bloqueoActivo = true;
    ocultarAvisoBloqueo(card);
    bloquearInteraccionCard(card, false);
    alternarAnilloEdicion(card, true);

    iniciarHeartbeat(puntoId, (mensaje) => {
        card._bloqueoActivo = false;
        mostrarAvisoBloqueo(card, mensaje, 'ocupado');
        bloquearInteraccionCard(card, true);
        alternarAnilloEdicion(card, false);
    });
}

/**
 * Al tomar el bloqueo (con éxito), el servidor devuelve el contenido/versión
 * tal cual están en ese instante — no basta con confiar en lo último que llegó
 * por WebSocket, porque ese evento se puede perder (reconexión, etc.). Si de
 * verdad no hay diferencia (el caso normal) no se toca el editor para no
 * mover el cursor de donde la persona hizo clic.
 */
function sincronizarDesdeServidor(card, resultado) {
    if (!card._editor) return;

    if (resultado.contenidoHtml != null && resultado.contenidoHtml !== card._editor.getHTML()) {
        card._editor.commands.setContent(resultado.contenidoHtml, { emitUpdate: false });
        const soloLectura = card.querySelector('[data-contenido-solo-lectura]');
        if (soloLectura) soloLectura.innerHTML = resultado.contenidoHtml;
    }

    if (resultado.version != null) {
        card.dataset.version = resultado.version;
    }
}

async function manejarEnfoque(card) {
    if (card._bloqueoActivo) return;

    const resultado = await tomarBloqueo(card.dataset.puntoId);

    if (!resultado.ok) {
        mostrarAvisoBloqueo(card, resultado.mensaje, 'ocupado');
        bloquearInteraccionCard(card, true);
        return;
    }

    sincronizarDesdeServidor(card, resultado);
    activarBloqueoLocal(card);
}

/**
 * Es el clic en "Reintentar"/"Actualizar" del aviso de bloqueo. Sirve para
 * los dos colores: en amarillo vuelve a intentar tomar el bloqueo (si la otra
 * persona lo sigue teniendo, se queda/vuelve amarillo con el mensaje al día);
 * en verde, el mismo intento debería tener éxito y lo deja editar de una vez,
 * sin recargar la página si el editor ya estaba montado.
 */
async function reintentarBloqueo(card) {
    const boton = card.querySelector('[data-mensaje-bloqueo] [data-accion="actualizar-pagina"]');
    if (boton) boton.disabled = true;

    try {
        if (!card._editor) {
            // Se renderizó de solo lectura desde el inicio: no hay editor que
            // activar en vivo, así que aquí sí hace falta recargar la página.
            await recargarConConfirmacion();
            return;
        }

        const resultado = await tomarBloqueo(card.dataset.puntoId);

        if (!resultado.ok) {
            mostrarAvisoBloqueo(card, resultado.mensaje, 'ocupado');
            return;
        }

        sincronizarDesdeServidor(card, resultado);
        activarBloqueoLocal(card);
        card._editor.commands.focus('end');
    } finally {
        if (boton) boton.disabled = false;
    }
}

async function manejarDesenfoque(card) {
    if (!card._bloqueoActivo) return;

    // Si hay un autoguardado pendiente, se manda ya (sin esperar los 2.5s) antes
    // de soltar el bloqueo. Y si el autoguardado automático ya había arrancado
    // solo un instante antes del clic afuera (estado "guardando", no
    // "pendiente"), también se espera a que ese guardado en curso termine —
    // si no, el bloqueo se suelta con un guardado todavía en el aire, y una
    // reentrada rápida al mismo punto puede terminar pisando la versión con
    // una desactualizada, provocando un conflicto en el guardado siguiente. El
    // resaltado azul se queda puesto durante todo esto, aunque el foco del
    // navegador ya se haya ido — recién se quita al final, cuando el guardado
    // y la liberación del bloqueo ya terminaron de verdad.
    if (card.dataset.estadoGuardado === 'pendiente') {
        await card._autoguardar.ejecutarYa(card);
    } else if (card._guardando) {
        await card._guardadoPromesa;
    }

    card._bloqueoActivo = false;
    await liberarBloqueo(card.dataset.puntoId);
    alternarAnilloEdicion(card, false);
}

function mostrarConflicto(card, contenidoServidor, nuevaVersion) {
    const miContenido = card._editor.getHTML();

    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4';
    overlay.innerHTML = `
        <div class="card max-w-2xl w-full p-5 space-y-4">
            <h3 class="font-display font-semibold text-stone-800">Alguien más guardó este punto antes que tú</h3>
            <p class="text-sm text-stone-600">Elige qué contenido quieres conservar; no se sobrescribe nada automáticamente.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <p class="text-xs font-medium text-stone-500 mb-1">Tu versión (sin guardar)</p>
                    <div class="border border-stone-200 rounded-lg p-2 text-sm max-h-60 overflow-y-auto contenido-enriquecido"></div>
                </div>
                <div>
                    <p class="text-xs font-medium text-stone-500 mb-1">Versión guardada en el servidor</p>
                    <div class="border border-stone-200 rounded-lg p-2 text-sm max-h-60 overflow-y-auto contenido-enriquecido"></div>
                </div>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-accion="usar-servidor" class="btn btn-secondary btn-sm">Usar la del servidor</button>
                <button type="button" data-accion="usar-mia" class="btn btn-primary btn-sm">Mantener la mía</button>
            </div>
        </div>
    `;

    // El contenido de ambas columnas ya viene saneado (uno del servidor vía
    // HTMLPurifier, el otro directo del esquema controlado de TipTap) — se
    // asigna aparte para no interpolar strings dentro del innerHTML de arriba.
    const columnas = overlay.querySelectorAll('.contenido-enriquecido');
    columnas[0].innerHTML = miContenido;
    columnas[1].innerHTML = contenidoServidor;

    document.body.appendChild(overlay);

    overlay.querySelector('[data-accion="usar-servidor"]').addEventListener('click', () => {
        // emitUpdate: false — si no, setContent dispara onUpdate y programa un
        // autoguardado innecesario justo después de resolver el conflicto.
        card._editor.commands.setContent(contenidoServidor, { emitUpdate: false });
        card.dataset.version = nuevaVersion;
        marcarEstadoGuardado(card.querySelector('[data-estado-guardado]'), 'idle');
        overlay.remove();
    });

    overlay.querySelector('[data-accion="usar-mia"]').addEventListener('click', async () => {
        card.dataset.version = nuevaVersion;
        overlay.remove();
        await guardarPunto(card);
    });
}

/**
 * Envoltorio de reentrancia: si ya hay un guardado en curso para este punto,
 * no dispara uno nuevo en paralelo — devuelve la MISMA promesa del que ya
 * está corriendo, para que quien llame (p. ej. manejarDesenfoque) pueda
 * esperar a que de verdad termine antes de soltar el bloqueo, en vez de
 * asumir que "no pendiente" significa "ya no hay nada corriendo".
 */
function guardarPunto(card) {
    if (card._guardando) {
        return card._guardadoPromesa;
    }

    card._guardando = true;
    card._guardadoPromesa = ejecutarGuardadoPunto(card).finally(() => {
        card._guardando = false;
    });

    return card._guardadoPromesa;
}

async function ejecutarGuardadoPunto(card) {
    const indicador = card.querySelector('[data-estado-guardado]');
    marcarEstadoGuardado(indicador, 'guardando');

    try {
        const respuesta = await fetch(`/puntos/${card.dataset.puntoId}`, {
            method: 'PUT',
            headers: cabecerasJson(),
            body: JSON.stringify({
                contenido_html: card._editor.getHTML(),
                version: Number(card.dataset.version),
            }),
        });

        const datos = await respuesta.json().catch(() => ({}));

        if (respuesta.status === 409 && datos.conflicto) {
            mostrarConflicto(card, datos.punto_servidor.contenido_html, datos.punto_servidor.version);
            return;
        }

        if (!respuesta.ok) {
            marcarEstadoGuardado(indicador, 'error');
            return;
        }

        card.dataset.version = datos.punto.version;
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

async function eliminarPunto(card) {
    const confirmado = await confirmarAccion({
        titulo: 'Eliminar punto',
        mensaje: '¿Eliminar este punto? Esta acción no se puede deshacer.',
        textoConfirmar: 'Eliminar',
        peligroso: true,
    });
    if (!confirmado) {
        return;
    }

    const lista = card.closest('[data-lista-puntos]');
    const bloque = card.closest('[data-bloque-seccion]');

    card._autoguardar?.cancelar();
    detenerHeartbeat(card.dataset.puntoId);

    const respuesta = await fetch(`/puntos/${card.dataset.puntoId}`, {
        method: 'DELETE',
        headers: cabecerasJson(),
    });

    if (!respuesta.ok) {
        await manejarError(respuesta);
        return;
    }

    const { puntos } = await respuesta.json();

    card._editor?.destroy();
    card.remove();
    actualizarEtiquetas(lista, puntos);
    actualizarMensajeVacio(bloque);
}

function ejecutarComando(card, comando) {
    const editor = card._editor;
    if (comando === 'bold') {
        editor.chain().focus().toggleBold().run();
    } else if (comando === 'italic') {
        editor.chain().focus().toggleItalic().run();
    } else if (comando === 'tabla') {
        insertarTabla(editor);
    } else if (comando === 'imagen') {
        card.querySelector('[data-input-imagen]')?.click();
    }
}

function montarEditorEnCard(card) {
    const contenedor = card.querySelector('[data-editor-contenido]');
    const htmlInicial = contenedor.innerHTML.trim() || '<p></p>';
    contenedor.innerHTML = '';

    card._autoguardar = crearDebounce(guardarPunto, ESPERA_AUTOGUARDADO_MS);
    marcarEstadoGuardado(card.querySelector('[data-estado-guardado]'), 'idle');

    card._editor = crearEditorPunto(contenedor, htmlInicial, {
        onUpdate: () => {
            marcarEstadoGuardado(card.querySelector('[data-estado-guardado]'), 'pendiente');
            card._autoguardar(card);
        },
        onFocus: () => encolar(card, () => manejarEnfoque(card)),
        // No se suelta ni se guarda apenas se detecta el blur: se espera un
        // instante por si el foco vuelve solo al mismo cuadro (por ejemplo, al
        // hacer clic en un botón de la barra de herramientas, que primero le
        // quita el foco al editor y luego se lo devuelve al ejecutar el
        // comando). Si de verdad el foco terminó en otro lado, ahí sí se
        // procede a guardar y soltar el bloqueo — encolado detrás de
        // cualquier enfoque/desenfoque anterior que todavía esté en curso.
        onBlur: () => {
            setTimeout(() => {
                if (!card.contains(document.activeElement)) {
                    encolar(card, () => manejarDesenfoque(card));
                }
            }, 0);
        },
    });

    // Sin esto, el simple mousedown sobre el botón ya le roba el foco al
    // editor antes de que corra el comando (blur/focus innecesarios en cada
    // clic de la barra).
    card.querySelector('[data-toolbar]')?.addEventListener('mousedown', (evento) => {
        if (evento.target.closest('[data-cmd]')) {
            evento.preventDefault();
        }
    });

    card.querySelectorAll('[data-cmd]').forEach((boton) => {
        boton.addEventListener('click', () => ejecutarComando(card, boton.dataset.cmd));
    });

    const inputImagen = card.querySelector('[data-input-imagen]');
    inputImagen?.addEventListener('change', async (evento) => {
        const archivo = evento.target.files[0];
        evento.target.value = '';
        if (!archivo) return;
        try {
            await insertarImagenDesdeArchivo(card._editor, archivo);
        } catch (error) {
            alert(error.message);
        }
    });

    card.querySelector('[data-accion="eliminar-punto"]')?.addEventListener('click', () => eliminarPunto(card));
    card.querySelector('[data-accion="actualizar-pagina"]')?.addEventListener('click', () => encolar(card, () => reintentarBloqueo(card)));
}

/**
 * Wiring mínimo de un punto SIERJU: no tiene editor de texto que montar, solo
 * el botón de eliminar (mismo eliminarPunto() de siempre, no le importa el
 * tipo de punto) y su propia tabla de filas embebida.
 */
function montarPuntoSierju(card) {
    card.querySelector('[data-accion="eliminar-punto"]')?.addEventListener('click', () => eliminarPunto(card));
    inicializarPuntoSierju(card);
}

async function agregarPunto(boton) {
    const seccionId = boton.dataset.seccionId;
    const bloque = boton.closest('[data-bloque-seccion]');
    const lista = bloque.querySelector('[data-lista-puntos]');
    const plantilla = bloque.querySelector('[data-plantilla-punto]');

    boton.disabled = true;
    try {
        const respuesta = await fetch('/puntos', {
            method: 'POST',
            headers: cabecerasJson(),
            body: JSON.stringify({ seccion_id: seccionId, contenido_html: '<p></p>' }),
        });

        if (!respuesta.ok) {
            await manejarError(respuesta);
            return;
        }

        const { punto } = await respuesta.json();

        const nodo = plantilla.content.firstElementChild.cloneNode(true);
        nodo.dataset.puntoId = punto.id;
        nodo.dataset.version = punto.version;
        nodo.querySelector('[data-etiqueta]').textContent = punto.etiqueta;
        lista.appendChild(nodo);
        montarEditorEnCard(nodo);
        actualizarMensajeVacio(bloque);
        nodo.querySelector('.ProseMirror')?.focus();
    } finally {
        boton.disabled = false;
    }
}

function elementoDespuesDe(contenedor, y) {
    const elementos = [...contenedor.querySelectorAll('[data-punto]:not(.opacity-50)')];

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

async function confirmarReordenamiento(lista) {
    const seccionId = lista.closest('[data-bloque-seccion]').dataset.seccionId;
    const ids = [...lista.querySelectorAll('[data-punto]')]
        .map((el) => Number(el.dataset.puntoId))
        .filter((id) => Number.isInteger(id) && id > 0);

    if (ids.length === 0) return;

    const respuesta = await fetch('/puntos/reordenar', {
        method: 'PATCH',
        headers: cabecerasJson(),
        body: JSON.stringify({ seccion_id: seccionId, orden: ids }),
    });

    if (!respuesta.ok) {
        await manejarError(respuesta);
        window.location.reload();
        return;
    }

    const { puntos } = await respuesta.json();
    actualizarEtiquetas(lista, puntos);
}

function activarArrastreYSuelte(lista) {
    lista.addEventListener('dragstart', (evento) => {
        const grip = evento.target.closest('[data-grip]');
        if (!grip) {
            evento.preventDefault();
            return;
        }
        const card = grip.closest('[data-punto]');
        card.classList.add('opacity-50');
        evento.dataTransfer.setData('text/plain', card.dataset.puntoId);
        evento.dataTransfer.effectAllowed = 'move';
    });

    lista.addEventListener('dragend', (evento) => {
        evento.target.closest('[data-punto]')?.classList.remove('opacity-50');
    });

    lista.addEventListener('dragover', (evento) => {
        evento.preventDefault();
        const arrastrado = lista.querySelector('.opacity-50');
        if (!arrastrado) return;

        const despuesDe = elementoDespuesDe(lista, evento.clientY);
        if (despuesDe == null) {
            lista.appendChild(arrastrado);
        } else {
            lista.insertBefore(arrastrado, despuesDe);
        }
    });

    lista.addEventListener('drop', (evento) => {
        evento.preventDefault();
        confirmarReordenamiento(lista);
    });
}

/**
 * Reacciona a un bloqueo tomado por otro navegador (llega vía Reverb). Solo
 * puede actuar sobre tarjetas que ya tienen un editor montado (las propias);
 * las que se renderizaron de solo lectura porque ya estaban bloqueadas al
 * cargar la página no tienen editor que deshabilitar.
 */
export function manejarBloqueoRemoto({ punto_id: puntoId, bloqueado_por_nombre: nombre }) {
    const card = document.querySelector(`[data-punto-id="${puntoId}"]`);
    if (!card || !card._editor || card._bloqueoActivo) return;

    mostrarAvisoBloqueo(card, `${nombre} está editando esto ahora mismo.`, 'ocupado');
    bloquearInteraccionCard(card, true);
}

export function manejarLiberacionRemota({ punto_id: puntoId, contenido_html: contenidoHtml, version }) {
    const card = document.querySelector(`[data-punto-id="${puntoId}"]`);
    if (!card) return;

    if (card._editor) {
        if (card._bloqueoActivo) return;

        // Mientras estuvo bloqueado no pudimos escribir nada aquí, así que no hay
        // nada propio que proteger: es seguro refrescar en silencio con lo que
        // guardó quien lo tenía. Si no se hace esto, el primer autoguardado de
        // quien esperaba choca de una porque su copia quedó desactualizada.
        if (contenidoHtml != null) {
            card._editor.commands.setContent(contenidoHtml, { emitUpdate: false });
            const soloLectura = card.querySelector('[data-contenido-solo-lectura]');
            if (soloLectura) soloLectura.innerHTML = contenidoHtml;
        }
        if (version != null) {
            card.dataset.version = version;
        }

        // Se queda oculto/deshabilitado (amarillo->verde) hasta que la propia
        // persona haga clic para entrar — no se reactiva solo.
        mostrarAvisoBloqueo(card, 'Ya está libre — haz clic para editar.', 'liberado');
        return;
    }

    // Tarjeta renderizada de solo lectura porque ya estaba bloqueada al cargar
    // la página: no se puede convertir a editor en vivo sin recargar, pero sí
    // se avisa que ya quedó libre y se refresca el texto mostrado mientras tanto.
    if (contenidoHtml != null) {
        const soloLectura = card.querySelector('[data-contenido-solo-lectura]');
        if (soloLectura) soloLectura.innerHTML = contenidoHtml;
    }
    mostrarAvisoBloqueo(card, 'Ya está libre — actualiza la página para poder editarlo.', 'liberado');
}

export function inicializarPuntos() {
    document.querySelectorAll('[data-bloque-seccion]').forEach((bloque) => {
        const lista = bloque.querySelector('[data-lista-puntos]');

        lista.querySelectorAll('[data-punto]').forEach((card) => {
            if (card.dataset.tipoPunto === 'tabla_sierju') {
                // El bloqueo de un punto SIERJU es de su tabla de filas (ver
                // filas.js), no de un editor de texto — el banner ya trae su
                // propio botón "Reintentar/Actualizar" wireado en montarPuntoSierju.
                montarPuntoSierju(card);
                return;
            }

            // Los puntos ya bloqueados por otro usuario al cargar la página se
            // muestran de solo lectura (ver _punto-editable.blade.php) y no traen
            // editor que montar — pero sí necesitan el botón activo.
            if (card.hasAttribute('data-bloqueado-por-otro')) {
                card.querySelector('[data-accion="actualizar-pagina"]')?.addEventListener('click', () => encolar(card, () => reintentarBloqueo(card)));
                return;
            }
            montarEditorEnCard(card);
        });

        bloque.querySelectorAll('[data-accion="agregar-punto"]').forEach((boton) => {
            boton.addEventListener('click', (evento) => agregarPunto(evento.currentTarget));
        });

        activarArrastreYSuelte(lista);
    });
}
