import { Navigate, Outlet } from 'react-router-dom'
import { useUsuarioActual } from '@/lib/useUsuarioActual'

/** Guard de autenticación centralizado para todas las rutas protegidas — antes cada pantalla resolvía "no hay usuario" por su cuenta. */
export function RequireAuth() {
  const { usuario, cargando } = useUsuarioActual()

  if (cargando) {
    return <p className="p-8 text-muted-foreground">Cargando…</p>
  }

  if (!usuario) {
    return <Navigate to="/login" replace />
  }

  return <Outlet />
}
