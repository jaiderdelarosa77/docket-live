import { NavLink, Outlet, Link } from 'react-router-dom'
import { useUsuarioActual } from '@/lib/useUsuarioActual'
import { FormularioLogin } from '@/dev/FormularioLogin'
import { cn } from '@/lib/utils'

const ENLACES = [
  { ruta: '/admin/secciones', etiqueta: 'Secciones' },
  { ruta: '/admin/despachos', etiqueta: 'Despachos' },
  { ruta: '/admin/usuarios', etiqueta: 'Usuarios' },
  { ruta: '/admin/sesiones', etiqueta: 'Sesiones' },
  { ruta: '/admin/bloqueos', etiqueta: 'Bloqueos' },
  { ruta: '/admin/auditoria', etiqueta: 'Auditoría' },
]

/** Puerto de admin/layout.blade.php — el guard de admin real vive en el backend (middleware `admin`); esto solo evita el parpadeo de contenido. */
export function AdminLayout() {
  const { usuario, cargando } = useUsuarioActual()

  if (cargando) {
    return <p className="p-8 text-muted-foreground">Cargando…</p>
  }

  if (!usuario) {
    return <FormularioLogin onExito={() => window.location.reload()} />
  }

  if (usuario.rol !== 'admin') {
    return (
      <div className="mx-auto max-w-md space-y-3 p-8 text-center">
        <p className="text-foreground">Esta sección es solo para administradores.</p>
        <Link to="/sesiones" className="text-sm text-primary underline underline-offset-4">
          Volver a la sesión
        </Link>
      </div>
    )
  }

  return (
    <div className="min-h-svh bg-background">
      <div className="mx-auto flex max-w-6xl gap-6 px-4 py-8">
        <aside className="w-52 flex-shrink-0 space-y-1">
          <nav className="space-y-1">
            {ENLACES.map((enlace) => (
              <NavLink
                key={enlace.ruta}
                to={enlace.ruta}
                className={({ isActive }) =>
                  cn(
                    'block rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                    isActive ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground',
                  )
                }
              >
                {enlace.etiqueta}
              </NavLink>
            ))}
          </nav>
          <Link
            to="/sesiones"
            className="mt-4 block rounded-lg px-3 py-2 text-sm text-muted-foreground hover:bg-muted hover:text-foreground"
          >
            ← Volver a la sesión
          </Link>
        </aside>

        <main className="min-w-0 flex-1">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
