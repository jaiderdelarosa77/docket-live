const API_URL = import.meta.env.VITE_API_URL ?? 'http://localhost:8000'

function leerCookie(nombre: string): string | null {
  const coincidencia = document.cookie.match(new RegExp(`(?:^|; )${nombre}=([^;]*)`))
  return coincidencia ? decodeURIComponent(coincidencia[1]) : null
}

/**
 * Sanctum SPA exige una cookie CSRF antes de cualquier POST/PUT/DELETE
 * "stateful" — sin esto el backend responde 419. Se pide una sola vez por
 * sesión de navegador (si ya existe la cookie, no hace falta repetirlo).
 */
async function asegurarCookieCsrf(): Promise<void> {
  if (leerCookie('XSRF-TOKEN')) return
  await fetch(`${API_URL}/sanctum/csrf-cookie`, { credentials: 'include' })
}

/** Extrae el `message` de una respuesta de error de Laravel (422/403/etc.), con un texto de reserva si no viene. */
export async function mensajeError(respuesta: Response, reserva: string): Promise<string> {
  const datos = await respuesta.json().catch(() => ({}))
  return datos.message ?? reserva
}

export async function apiFetch(path: string, options: RequestInit = {}): Promise<Response> {
  await asegurarCookieCsrf()
  const xsrfToken = leerCookie('XSRF-TOKEN')

  return fetch(`${API_URL}${path}`, {
    ...options,
    credentials: 'include',
    headers: {
      Accept: 'application/json',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...(xsrfToken ? { 'X-XSRF-TOKEN': xsrfToken } : {}),
      ...options.headers,
    },
  })
}
