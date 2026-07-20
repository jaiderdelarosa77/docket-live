import { cabeceras, manejarError } from './http';

/**
 * "Generar Word de sala" era un <form> con POST normal del navegador: sin
 * feedback mientras el script Python corre (hasta 60s, ver
 * GeneracionWordController), y si fallaba (abort 500) el usuario solo veía
 * la página de error del navegador, nada dentro de la app. Se pasa a fetch +
 * blob para poder mostrar un estado de carga y manejar el error igual que el
 * resto de la app (manejarError -> alert), conservando la descarga real del
 * archivo tal como la nombra el backend (Content-Disposition).
 */
function extraerNombreArchivo(respuesta, alternativa) {
    const disposicion = respuesta.headers.get('Content-Disposition') || '';
    const coincidencia = disposicion.match(/filename="?([^"]+)"?/);
    return coincidencia ? coincidencia[1] : alternativa;
}

async function generarWord(form) {
    const boton = form.querySelector('button[type="submit"]');
    const contenidoOriginal = boton.innerHTML;

    boton.disabled = true;
    boton.innerHTML = '<span class="w-3.5 h-3.5 border-2 border-current border-t-transparent rounded-full animate-spin"></span> Generando…';

    try {
        const respuesta = await fetch(form.action, {
            method: 'POST',
            headers: cabeceras(),
        });

        if (!respuesta.ok) {
            await manejarError(respuesta);
            return;
        }

        const blob = await respuesta.blob();
        const nombre = extraerNombreArchivo(respuesta, 'sala.docx');

        const url = URL.createObjectURL(blob);
        const enlace = document.createElement('a');
        enlace.href = url;
        enlace.download = nombre;
        document.body.appendChild(enlace);
        enlace.click();
        enlace.remove();
        URL.revokeObjectURL(url);
    } catch (_error) {
        alert('No se pudo generar el documento Word. Intenta de nuevo.');
    } finally {
        boton.disabled = false;
        boton.innerHTML = contenidoOriginal;
    }
}

export function inicializarGeneracionWord() {
    document.querySelectorAll('[data-accion="generar-word"]').forEach((form) => {
        form.addEventListener('submit', (evento) => {
            evento.preventDefault();
            generarWord(form);
        });
    });
}
