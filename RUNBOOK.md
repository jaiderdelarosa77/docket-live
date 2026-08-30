# Runbook de despliegue — Puntos de Sala

Fase 5 de `MIGRACION.md`: primer lanzamiento a producción. Es el primer go-live real del proyecto — no hay versión anterior en producción que proteger ni datos que migrar en caliente.

## Arquitectura

Tres procesos independientes, sin acoplamiento de despliegue entre sí:

| Pieza | Qué es | Cómo se sirve |
|---|---|---|
| **Laravel API** (`backend/`) | API JSON pura (Sanctum SPA), MySQL | PHP-FPM detrás de nginx (o equivalente) |
| **Hocuspocus** (`hocuspocus/`) | Servicio Node — colaboración CRDT (Yjs/TipTap) | Proceso Node persistente (`hocuspocus/Dockerfile` ya incluido, o `node dist/server.js` vía systemd/pm2) |
| **React** (`frontend/`) | SPA (Vite build) | Archivos estáticos (`dist/`) servidos por nginx/CDN — **no necesita Node en producción** |

Orden de arranque: **Laravel primero**. Hocuspocus llama a `GET/PUT /api/internal/puntos/{punto}/...` (`onLoadDocument`/`onStoreDocument`) contra la API — si arranca antes que Laravel, las primeras conexiones colaborativas fallarán al cargar contenido (se recuperan solas en la siguiente conexión, pero es evitable con el orden correcto).

## Variables de entorno obligatorias

### Backend (`backend/.env`, plantilla en `backend/.env.example`)

| Variable | Valor en producción |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | **`false`** — con `true` cualquier 500 devuelve stack trace completo (rutas de archivo, versiones de paquetes) al cliente. Verificado manualmente en la Fase 4: un error con `APP_DEBUG=true` filtró la ruta absoluta del proyecto y la versión exacta de Laravel/Sanctum. |
| `APP_KEY` | Generar con `php artisan key:generate` — nunca reusar la de otro entorno |
| `APP_URL` | URL pública real de la API (ej. `https://api.tudominio.gov.co`) |
| `SESSION_SECURE_COOKIE` | **`true`** — sin esto la cookie de sesión viaja sin el flag `Secure` aunque el sitio esté en HTTPS |
| `SESSION_DOMAIN` | Dominio raíz compartido entre API y frontend si aplica (ej. `.tudominio.gov.co`), o `null` si son hosts distintos sin subdominio común |
| `FRONTEND_URL` | Origin real del frontend (ej. `https://sala.tudominio.gov.co`) |
| `SANCTUM_STATEFUL_DOMAINS` | Mismo host que `FRONTEND_URL`, sin esquema (ej. `sala.tudominio.gov.co`) — si no coincide exacto, Sanctum no emite la cookie de sesión SPA y todo login falla en silencio |
| `DB_*` | Credenciales de la base de datos de producción |
| `HOCUSPOCUS_JWT_SECRET`, `HOCUSPOCUS_INTERNAL_SECRET` | Generar cada uno con `openssl rand -hex 32` — **deben coincidir exactamente** con los mismos valores en `hocuspocus/.env` |
| `PYTHON_BIN` | Ruta al intérprete de Python usado por `scripts/generar_word.py` en el servidor real |

### Hocuspocus (`hocuspocus/.env` o variables de entorno del contenedor)

| Variable | Valor |
|---|---|
| `HOCUSPOCUS_JWT_SECRET` | Igual al de `backend/.env` |
| `HOCUSPOCUS_INTERNAL_SECRET` | Igual al de `backend/.env` |
| `LARAVEL_INTERNAL_URL` | URL interna de la API (ej. `http://laravel:8000` en red Docker, o `http://127.0.0.1:8000` si comparten host) |
| `PORT` | `1234` (o el que exponga el proxy) |

### Frontend (`frontend/.env`, build-time — Vite las incrusta en el bundle)

| Variable | Valor |
|---|---|
| `VITE_API_URL` | URL pública de la API (ej. `https://api.tudominio.gov.co`) |
| `VITE_HOCUSPOCUS_URL` | URL WebSocket pública de Hocuspocus (ej. `wss://colab.tudominio.gov.co`) — **`wss://`, no `ws://`**, si el sitio es HTTPS (obligatorio: un navegador en una página HTTPS bloquea WebSockets `ws://` sin cifrar) |

## Checklist pre-despliegue

1. `cd backend && composer install --no-dev --optimize-autoloader`
2. `php artisan migrate --force`
3. `php artisan storage:link` (necesario para que `/storage/puntos-imagenes/...` sirva las imágenes subidas al editor)
4. `php artisan config:cache && php artisan route:cache`
5. `cd hocuspocus && npm install --omit=dev && npm run build`
6. `cd frontend && npm install && npm run build` → sube el contenido de `frontend/dist/` al hosting estático
7. Confirmar que `backend/routes/api.php` expone `GET /up` (Laravel health check ya registrado en `bootstrap/app.php`) — usarlo para el health check del balanceador/orquestador

## Arranque

- **Laravel**: PHP-FPM + nginx apuntando a `backend/public/`, o `php artisan serve` solo para pruebas (nunca en producción — no es un servidor apto para carga real).
- **Hocuspocus**: `docker compose up -d hocuspocus` (ya definido en `docker-compose.yml`) o `node hocuspocus/dist/server.js` bajo un supervisor (systemd/pm2) para reinicio automático si el proceso muere.
- **React**: sin proceso propio — el build es estático. Configurar el servidor web para servir `index.html` en cualquier ruta no encontrada (SPA con React Router: `try_files $uri /index.html;` en nginx), o las rutas internas (`/sesiones`, `/admin/...`) devuelven 404 al refrescar la página.

## Revisión de seguridad — qué se hizo en esta fase

- Rate limiting en `POST /api/login` (`throttle:6,1` — 6 intentos/minuto) contra fuerza bruta de contraseña.
- Cabeceras de respuesta (`X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy: strict-origin-when-cross-origin`) en todas las rutas — `AgregarCabecerasDeSeguridad` middleware.
- `composer audit` limpio: se actualizaron `league/commonmark` (3 CVEs, 1 alto) y `guzzlehttp/guzzle` (5 CVEs, 1 alto) a versiones parcheadas dentro del mismo rango mayor que ya soporta `laravel/framework` — sin downgrade ni breaking changes.
- `npm audit` (frontend): ya estaba en 0 vulnerabilidades.
- Se confirmó que el HTML de los puntos de texto pasa por `SanitizadorHtml::limpiar()` (HTMLPurifier, allowlist de tags) tanto al guardar por REST como al guardar desde el editor colaborativo (hook `onStoreDocument` de Hocuspocus) — sin XSS almacenado abierto en los 3 puntos donde el frontend usa `dangerouslySetInnerHTML`.
- `PuntoController`: el evento de broadcast en tiempo real (`store`/`update`/`destroy`/`reordenar`) ya no puede tumbar una petición que sí tuvo éxito en la base de datos — antes, si Reverb estaba caído, el cliente veía un 500 pese a que el punto ya había quedado guardado, y podía reintentar y duplicarlo.

## Accesibilidad (NTC 5854) — qué se hizo en esta fase

- `frontend/index.html`: `lang="es"` (estaba en `en` pese a ser una app 100% en español) y título de pestaña real ("Puntos de Sala", antes el placeholder "frontend" de Vite).
- Los 6 botones solo-ícono de la barra de herramientas del editor (negrita, cursiva, deshacer, rehacer, tabla, imagen) tienen `aria-label` explícito — antes su única etiqueta vivía en un tooltip de Radix que no garantiza el nombre accesible del botón (WCAG 4.1.2).
- La paleta institucional (azul + grises) ya se diseñó en la Fase 3 con meta de contraste AA.

## Go-live checklist (depende del entorno real — no se puede cerrar desde este repo)

- [ ] Certificado TLS real en los 3 dominios (API, frontend, Hocuspocus) — sin esto `SESSION_SECURE_COOKIE=true` rompe el login y `wss://` no conecta.
- [ ] Backup automatizado de la base de datos MySQL (frecuencia y retención según política del área).
- [ ] Auditoría de accesibilidad con herramienta automatizada (Lighthouse/axe) contra el entorno real de producción — la pasada de esta fase fue una revisión de código dirigida, no una certificación NTC 5854 formal.
- [ ] Prueba de carga básica antes de la primera sesión real con todos los despachos conectados a la vez.
- [ ] Monitoreo del endpoint `/up` (Laravel) y del proceso Hocuspocus (reinicio automático si cae).
- [ ] Revisar que `SESSION_DOMAIN`/`SANCTUM_STATEFUL_DOMAINS`/CORS apunten a los dominios reales, no a `localhost` (error silencioso más común al pasar de desarrollo a producción: el login "no hace nada" porque Sanctum no reconoce el origin del frontend).
