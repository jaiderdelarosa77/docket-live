# docket-live

Sistema de gestión de audiencias/sesiones judiciales. En migración de monolito Laravel (Blade) a Laravel API + React + shadcn/ui + Yjs/Hocuspocus — ver [`MIGRACION.md`](./MIGRACION.md) para el plan completo y las decisiones de arquitectura.

## Estructura del monorepo

- `backend/` — API Laravel (PHP 8.3, Laravel 13), autenticación vía Sanctum en modo SPA.
- `frontend/` — SPA React + Vite + TypeScript + shadcn/ui (en construcción).

## Desarrollo

### Backend

```bash
cd backend
composer install
cp .env.example .env   # y completar credenciales de base de datos
php artisan key:generate
php artisan migrate
php artisan serve
```

### Frontend

```bash
cd frontend
npm install
npm run dev
```

El frontend en desarrollo corre en `http://localhost:5173` y está configurado como origen de confianza (`SANCTUM_STATEFUL_DOMAINS`, CORS con `supports_credentials`) para autenticarse contra el backend Laravel vía cookies de sesión.
