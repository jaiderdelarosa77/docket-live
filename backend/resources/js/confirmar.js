/**
 * Reemplazo del confirm() nativo del navegador: antes cada acción destructiva
 * (eliminar punto/fila/sección, forzar cierre de sesión, liberar bloqueo,
 * recargar con cambios sin guardar) abría un diálogo del navegador —
 * bloqueaba el hilo, no se podía estilizar, y no decía con qué texto exacto
 * el botón iba a actuar. Este modal es asíncrono (Promise<boolean>) y sigue
 * el mismo sistema visual del resto de la app.
 */
function crearModal({ titulo, mensaje, textoConfirmar, textoCancelar, peligroso }) {
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 bg-stone-900/40 backdrop-blur-[2px] flex items-center justify-center z-50 p-4';

    const claseConfirmar = peligroso
        ? 'btn btn-md bg-red-600 text-white hover:bg-red-700 shadow-sm shadow-red-900/20 focus-visible:ring-red-500/50'
        : 'btn btn-primary btn-md';

    overlay.innerHTML = `
        <div class="card max-w-sm w-full p-5 space-y-3">
            <h3 class="font-display font-semibold text-stone-900">${titulo}</h3>
            <p class="text-sm text-stone-600 leading-relaxed">${mensaje}</p>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" data-accion="cancelar-confirmacion" class="btn btn-ghost btn-md">${textoCancelar}</button>
                <button type="button" data-accion="confirmar-confirmacion" class="${claseConfirmar}">${textoConfirmar}</button>
            </div>
        </div>
    `;

    return overlay;
}

export function confirmarAccion({
    titulo = 'Confirmar acción',
    mensaje,
    textoConfirmar = 'Confirmar',
    textoCancelar = 'Cancelar',
    peligroso = false,
} = {}) {
    return new Promise((resolve) => {
        const overlay = crearModal({ titulo, mensaje, textoConfirmar, textoCancelar, peligroso });
        document.body.appendChild(overlay);

        const cerrar = (resultado) => {
            document.removeEventListener('keydown', alTecla);
            overlay.remove();
            resolve(resultado);
        };

        const alTecla = (evento) => {
            if (evento.key === 'Escape') cerrar(false);
        };
        document.addEventListener('keydown', alTecla);

        overlay.addEventListener('mousedown', (evento) => {
            if (evento.target === overlay) cerrar(false);
        });

        overlay.querySelector('[data-accion="cancelar-confirmacion"]').addEventListener('click', () => cerrar(false));
        overlay.querySelector('[data-accion="confirmar-confirmacion"]').addEventListener('click', () => cerrar(true));
        overlay.querySelector('[data-accion="confirmar-confirmacion"]').focus();
    });
}

/**
 * Wiring declarativo para <form data-confirmar="mensaje" [data-confirmar-peligroso]
 * [data-confirmar-texto]>: intercepta el submit, muestra el modal, y si se
 * confirma vuelve a mandar el mismo form (con la bandera puesta para no
 * volver a interceptarlo la segunda vez).
 */
export function inicializarConfirmaciones() {
    document.querySelectorAll('form[data-confirmar]').forEach((form) => {
        form.addEventListener('submit', async (evento) => {
            if (form.dataset.confirmado === 'true') {
                delete form.dataset.confirmado;
                return;
            }

            evento.preventDefault();

            const confirmado = await confirmarAccion({
                mensaje: form.dataset.confirmar,
                textoConfirmar: form.dataset.confirmarTexto || 'Confirmar',
                peligroso: form.dataset.confirmarPeligroso === 'true',
            });

            if (confirmado) {
                form.dataset.confirmado = 'true';
                form.requestSubmit();
            }
        });
    });
}
