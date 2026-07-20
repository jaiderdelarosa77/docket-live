import { cabecerasJson } from './http';

// sessionStorage (no localStorage): "durante la sesión" — se mantiene al
// navegar entre pantallas (ej. al hacer clic en una fuente citada), pero se
// borra solo al cerrar la pestaña/navegador, no queda para siempre.
const CLAVE_ALMACENAMIENTO = 'asistente-chat';

function estadoVacio() {
    return { abierto: false, pregunta: null, datos: null };
}

function leerEstado() {
    try {
        const crudo = sessionStorage.getItem(CLAVE_ALMACENAMIENTO);
        return crudo ? { ...estadoVacio(), ...JSON.parse(crudo) } : estadoVacio();
    } catch (_error) {
        return estadoVacio();
    }
}

function guardarEstado(estado) {
    try {
        sessionStorage.setItem(CLAVE_ALMACENAMIENTO, JSON.stringify(estado));
    } catch (_error) {
        // sessionStorage lleno o bloqueado (modo privado estricto, etc.): el
        // chat sigue funcionando, solo no persiste entre navegaciones.
    }
}

function borrarEstado() {
    try {
        sessionStorage.removeItem(CLAVE_ALMACENAMIENTO);
    } catch (_error) {
        // idem
    }
}

function crearElemento(etiqueta, clases, texto) {
    const el = document.createElement(etiqueta);
    if (clases) el.className = clases;
    if (texto != null) el.textContent = texto;
    return el;
}

function crearCajaPregunta(pregunta) {
    const caja = crearElemento('div', 'bg-gray-50 border border-gray-200 rounded p-2');
    caja.appendChild(crearElemento('p', 'text-xs text-gray-500 mb-0.5', 'Pregunta'));
    caja.appendChild(crearElemento('p', 'text-sm text-gray-800 font-medium', pregunta));
    return caja;
}

function crearFuenteEnlace(fuente) {
    const enlace = crearElemento('a', 'block text-xs bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded p-2');
    enlace.href = fuente.url;

    enlace.appendChild(crearElemento('span', 'font-medium text-gray-600', `[Fuente ${fuente.numero}] `));
    enlace.appendChild(crearElemento('span', 'text-gray-500', fuente.fecha));
    enlace.appendChild(document.createTextNode(' · '));
    enlace.appendChild(crearElemento('span', 'text-gray-700 font-medium', `${fuente.seccion_codigo} — ${fuente.seccion_titulo}`));

    return enlace;
}

function mostrarIntroduccion(contenedor) {
    contenedor.replaceChildren(crearElemento('p', 'text-xs text-gray-500',
        'Responde en base al contenido guardado de las sesiones, usando un modelo local (no sale a internet). '
        + 'Puede tardar hasta un minuto — no hay GPU en este servidor. Verifica siempre las fuentes citadas antes '
        + 'de confiar en la respuesta.'));
}

function mostrarPensando(contenedor, pregunta) {
    contenedor.replaceChildren(
        crearCajaPregunta(pregunta),
        crearElemento('p', 'text-sm text-gray-500 italic', 'Pensando… (puede tardar hasta un minuto)'),
    );
}

function mostrarResultado(contenedor, pregunta, datos) {
    const nodos = [crearCajaPregunta(pregunta)];

    if (datos.error) {
        nodos.push(crearElemento('p', 'text-sm text-yellow-700 bg-yellow-50 border border-yellow-200 rounded p-2', datos.error));
    } else if (datos.respuesta) {
        const caja = crearElemento('div', 'bg-blue-50 border border-blue-200 rounded p-2');
        caja.appendChild(crearElemento('p', 'text-xs text-blue-700 font-medium mb-0.5', 'Respuesta'));
        caja.appendChild(crearElemento('p', 'text-sm text-gray-800 whitespace-pre-line', datos.respuesta));
        nodos.push(caja);
    }

    if (datos.fuentes && datos.fuentes.length > 0) {
        nodos.push(crearElemento('p', 'text-xs text-gray-500 mt-1', 'Fuentes:'));
        datos.fuentes.forEach((fuente) => nodos.push(crearFuenteEnlace(fuente)));
    }

    contenedor.replaceChildren(...nodos);
}

function mostrarErrorHttp(contenedor, mensaje) {
    contenedor.replaceChildren(
        crearElemento('p', 'text-sm text-red-700 bg-red-50 border border-red-200 rounded p-2', mensaje),
    );
}

async function enviarPregunta(form) {
    const input = form.querySelector('input[name="pregunta"]');
    const boton = form.querySelector('[data-accion="enviar-pregunta-asistente"]');
    const panel = form.closest('[data-panel-asistente]');
    const contenedor = panel.querySelector('[data-resultado-asistente]');
    const pregunta = input.value.trim();

    if (!pregunta) return;

    boton.disabled = true;
    input.disabled = true;
    mostrarPensando(contenedor, pregunta);

    try {
        const respuesta = await fetch('/asistente', {
            method: 'POST',
            headers: cabecerasJson(),
            body: JSON.stringify({ pregunta }),
        });

        if (!respuesta.ok) {
            const cuerpo = await respuesta.json().catch(() => ({}));
            const mensaje = cuerpo.message || 'Ocurrió un error inesperado.';
            mostrarErrorHttp(contenedor, mensaje);
            guardarEstado({ ...leerEstado(), pregunta, datos: { error: mensaje, respuesta: null, fuentes: [] } });
            return;
        }

        const datos = await respuesta.json();
        mostrarResultado(contenedor, pregunta, datos);
        guardarEstado({ ...leerEstado(), pregunta, datos });
        input.value = '';
    } catch (_error) {
        const mensaje = 'No se pudo conectar con el servidor. Intenta de nuevo.';
        mostrarErrorHttp(contenedor, mensaje);
        guardarEstado({ ...leerEstado(), pregunta, datos: { error: mensaje, respuesta: null, fuentes: [] } });
    } finally {
        boton.disabled = false;
        input.disabled = false;
    }
}

export function inicializarAsistenteFlotante() {
    const raiz = document.querySelector('[data-asistente-flotante]');
    if (!raiz) return;

    const boton = raiz.querySelector('[data-accion="alternar-asistente"]');
    const cerrar = raiz.querySelector('[data-accion="cerrar-asistente"]');
    const limpiar = raiz.querySelector('[data-accion="limpiar-asistente"]');
    const panel = raiz.querySelector('[data-panel-asistente]');
    const form = raiz.querySelector('[data-accion="formulario-asistente"]');
    const contenedor = raiz.querySelector('[data-resultado-asistente]');

    // Restaura la conversación si venía de otra pantalla (ej. clic en una
    // fuente citada) — por eso el chat ya no se "limpia" al navegar.
    const estado = leerEstado();
    if (estado.datos) {
        mostrarResultado(contenedor, estado.pregunta, estado.datos);
    }
    if (estado.abierto) {
        panel.classList.remove('hidden');
    }

    boton.addEventListener('click', () => {
        panel.classList.toggle('hidden');
        guardarEstado({ ...leerEstado(), abierto: !panel.classList.contains('hidden') });
        if (!panel.classList.contains('hidden')) {
            form.querySelector('input[name="pregunta"]')?.focus();
        }
    });

    cerrar.addEventListener('click', () => {
        panel.classList.add('hidden');
        guardarEstado({ ...leerEstado(), abierto: false });
    });

    limpiar.addEventListener('click', () => {
        borrarEstado();
        mostrarIntroduccion(contenedor);
        form.reset();
    });

    // A diferencia de un <a href> normal, este preventDefault es correcto e
    // intencional: el único propósito del formulario es mandar la pregunta
    // por fetch sin recargar la página.
    form.addEventListener('submit', (evento) => {
        evento.preventDefault();
        enviarPregunta(form);
    });
}
