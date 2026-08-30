import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

/**
 * Conecta a Reverb y suscribe el canal privado de una sesión. Devuelve la
 * instancia de Echo (o null si no hay sesión que escuchar en esta página).
 * Se expone también en window.Echo, para que http.js pueda adjuntar el
 * socket ID a las peticiones y así el backend excluya a este mismo
 * navegador de sus propios avisos (broadcast()->toOthers()).
 */
export function conectarTiempoReal(sesionId, manejadores) {
    if (!sesionId) return null;

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const echo = new Echo({
        broadcaster: 'reverb',
        key: import.meta.env.VITE_REVERB_APP_KEY,
        wsHost: import.meta.env.VITE_REVERB_HOST,
        wsPort: import.meta.env.VITE_REVERB_PORT || 80,
        wssPort: import.meta.env.VITE_REVERB_PORT || 443,
        forceTLS: (import.meta.env.VITE_REVERB_SCHEME || 'http') === 'https',
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': token,
                Accept: 'application/json',
            },
        },
    });

    window.Echo = echo;

    const canal = echo.private(`sesion.${sesionId}`);

    const eventos = {
        '.punto.guardado': manejadores.contenidoCambio,
        '.punto.eliminado': manejadores.contenidoCambio,
        '.puntos.reordenados': manejadores.contenidoCambio,
        '.fila.guardada': manejadores.contenidoCambio,
        '.fila.eliminada': manejadores.contenidoCambio,
        '.filas.reordenadas': manejadores.contenidoCambio,
        '.punto.bloqueado': manejadores.puntoBloqueado,
        '.punto.liberado': manejadores.puntoLiberado,
    };

    Object.entries(eventos).forEach(([nombre, manejador]) => {
        if (manejador) {
            canal.listen(nombre, manejador);
        }
    });

    return echo;
}
