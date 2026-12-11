/**
 * Vista de sala en "modo presentación": una sección a la vez en vez de
 * scroll infinito, pensada para cuando alguien está leyendo esto en voz alta
 * con la pantalla proyectada. Progressive enhancement puro — si este script
 * no corriera, todas las secciones ya vienen renderizadas y visibles en el
 * HTML (ver sala/mostrar.blade.php), así que el peor caso es el scroll
 * continuo de antes, nunca una pantalla en blanco.
 *
 * "Ver todo" es el escape hatch al scroll continuo — ahí las pills se
 * comportan como una tabla de contenidos (estilo Word/Google Docs): saltan
 * a la sección sin salir del modo, y la pill activa se marca sola según lo
 * que se ve en pantalla mientras alguien hace scroll a mano (scroll-spy).
 */
function actualizarPill(pill, activo) {
    pill.classList.toggle('bg-white/20', activo);
    pill.classList.toggle('text-white', activo);
    pill.classList.toggle('bg-white/8', !activo);
    pill.classList.toggle('hover:bg-white/15', !activo);
    pill.classList.toggle('text-stone-200', !activo);
}

export function inicializarPresentacion() {
    const raiz = document.querySelector('[data-presentacion]');
    if (!raiz) return;

    const paneles = [...raiz.querySelectorAll('[data-panel-seccion]')];
    if (paneles.length === 0) return;

    const pills = [...document.querySelectorAll('[data-pill-seccion]')];
    const barra = document.querySelector('[data-barra-navegacion-secciones]');
    const btnAnterior = document.querySelector('[data-accion="seccion-anterior"]');
    const btnSiguiente = document.querySelector('[data-accion="seccion-siguiente"]');
    const contador = document.querySelector('[data-contador-seccion]');
    const btnAlternarVista = document.querySelector('[data-accion="alternar-vista"]');

    const header = document.querySelector('header');
    const controlesFlotantes = document.querySelector('[data-controles-flotantes]');
    const btnOcultarHeader = document.querySelector('[data-accion="ocultar-header"]');
    const btnMostrarHeader = document.querySelector('[data-accion="mostrar-header"]');
    const btnAnteriorFlotante = document.querySelector('[data-accion="seccion-anterior-flotante"]');
    const btnSiguienteFlotante = document.querySelector('[data-accion="seccion-siguiente-flotante"]');
    const etiquetaFlotante = document.querySelector('[data-seccion-actual-flotante]');

    let verTodo = false;
    let indice = 0;

    const idInicial = window.location.hash.replace('#seccion-', '');
    const indiceInicial = paneles.findIndex((panel) => panel.dataset.seccionId === idInicial);
    if (indiceInicial >= 0) indice = indiceInicial;

    function render() {
        paneles.forEach((panel, i) => {
            panel.classList.toggle('hidden', !verTodo && i !== indice);
        });

        pills.forEach((pill) => {
            actualizarPill(pill, pill.dataset.seccionId === paneles[indice].dataset.seccionId);
        });

        if (contador) {
            contador.textContent = verTodo
                ? `Viendo las ${paneles.length} secciones`
                : `Sección ${indice + 1} de ${paneles.length}`;
        }
        if (btnAnterior) btnAnterior.disabled = verTodo || indice === 0;
        if (btnSiguiente) btnSiguiente.disabled = verTodo || indice === paneles.length - 1;
        // Las flotantes NO se deshabilitan por "Ver todo": son la única
        // interfaz disponible cuando el header (con el botón "Ver por
        // secciones") está oculto, así que siempre tienen que poder sacarte
        // de cualquier estado a una sección concreta — ver ir().
        if (btnAnteriorFlotante) btnAnteriorFlotante.disabled = indice === 0;
        if (btnSiguienteFlotante) btnSiguienteFlotante.disabled = indice === paneles.length - 1;
        if (etiquetaFlotante) etiquetaFlotante.textContent = pills[indice]?.textContent.trim() || '';
        barra?.classList.toggle('opacity-40', verTodo);
        if (btnAlternarVista) btnAlternarVista.textContent = verTodo ? 'Ver por secciones' : 'Ver todo';
    }

    function ir(nuevoIndice) {
        // Ir a una sección puntual (pill en modo foco, flecha del teclado,
        // control flotante) siempre saca de "Ver todo" — mientras que un clic
        // de pill ESTANDO en "Ver todo" no pasa por aquí (ver más abajo): ahí
        // solo se hace scroll, sin colapsar las demás secciones.
        verTodo = false;
        indice = Math.max(0, Math.min(paneles.length - 1, nuevoIndice));
        window.scrollTo({ top: 0, behavior: 'instant' });
        render();
    }

    btnAnterior?.addEventListener('click', () => ir(indice - 1));
    btnSiguiente?.addEventListener('click', () => ir(indice + 1));
    btnAnteriorFlotante?.addEventListener('click', () => ir(indice - 1));
    btnSiguienteFlotante?.addEventListener('click', () => ir(indice + 1));

    pills.forEach((pill) => {
        pill.addEventListener('click', (evento) => {
            evento.preventDefault();
            const i = paneles.findIndex((panel) => panel.dataset.seccionId === pill.dataset.seccionId);
            if (i < 0) return;

            if (verTodo) {
                indice = i;
                pills.forEach((p) => actualizarPill(p, p === pill));
                paneles[i].scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                ir(i);
            }
        });
    });

    btnAlternarVista?.addEventListener('click', () => {
        verTodo = !verTodo;
        render();
        if (verTodo) {
            // Mantiene la sección que se estaba viendo, ahora con todo lo demás
            // alrededor, en vez de tirar siempre para arriba del todo.
            paneles[indice]?.scrollIntoView({ behavior: 'instant', block: 'start' });
        } else {
            window.scrollTo({ top: 0, behavior: 'instant' });
        }
    });

    // Marca sola la pill activa mientras alguien hace scroll a mano dentro de
    // "Ver todo" — el mismo criterio que la tabla de contenidos de Word: la
    // sección que está arriba, justo debajo del header, es "la actual".
    const observador = new IntersectionObserver((entradas) => {
        if (!verTodo) return;

        entradas.forEach((entrada) => {
            if (!entrada.isIntersecting) return;
            const i = paneles.indexOf(entrada.target);
            if (i < 0 || i === indice) return;
            indice = i;
            pills.forEach((pill) => actualizarPill(pill, pill.dataset.seccionId === paneles[indice].dataset.seccionId));
        });
    }, { rootMargin: '-160px 0px -70% 0px', threshold: 0 });

    paneles.forEach((panel) => observador.observe(panel));

    // Corrige un caso borde típico del scroll-spy por bandas: si la última
    // sección es más corta que el alto de la ventana, su borde superior nunca
    // llega a entrar en la banda de detección de arriba — así que al llegar
    // al final real de la página se fuerza la última pill, sin depender del
    // observer para ese momento puntual.
    window.addEventListener('scroll', () => {
        if (!verTodo) return;
        const alFinal = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
        if (alFinal && indice !== paneles.length - 1) {
            indice = paneles.length - 1;
            pills.forEach((pill) => actualizarPill(pill, pill.dataset.seccionId === paneles[indice].dataset.seccionId));
        }
    }, { passive: true });

    // Ocultar el header completo mientras se proyecta, dejando solo un
    // control mínimo flotante — es manual a propósito (un botón, no
    // auto-ocultar al hacer scroll): con la sala mirando una pantalla grande,
    // que la barra aparezca y desaparezca sola según hacia dónde se mueve la
    // rueda es más ruido visual que el que resuelve.
    function ocultarHeader() {
        header?.classList.add('hidden');
        controlesFlotantes?.classList.remove('hidden');
    }

    function mostrarHeader() {
        header?.classList.remove('hidden');
        controlesFlotantes?.classList.add('hidden');
    }

    btnOcultarHeader?.addEventListener('click', ocultarHeader);
    btnMostrarHeader?.addEventListener('click', mostrarHeader);

    // Flechas del teclado para avanzar sin soltar el control remoto/mouse —
    // la vista de sala es 100% de solo lectura, no hay ningún campo de texto
    // que pueda robarse estas teclas. Funcionan igual con el header oculto,
    // así que un control remoto de presentaciones (que suele mandar
    // ArrowLeft/ArrowRight) sirve incluso sin los botones flotantes.
    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'ArrowRight') ir(indice + 1);
        if (evento.key === 'ArrowLeft') ir(indice - 1);
    });

    render();
}
