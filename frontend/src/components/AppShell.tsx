import { Link, NavLink, Outlet, useNavigate } from 'react-router-dom'
import { LogOut, Scale } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { useUsuarioActual } from '@/lib/useUsuarioActual'
import { Button } from '@/components/ui/button'
import { cn } from '@/lib/utils'

const ENLACES = [
  { ruta: '/sala', etiqueta: 'Vista de sala' },
  { ruta: '/buscar', etiqueta: 'Buscar' },
]

/** Puerto de layouts/app.blade.php — header persistente en toda pantalla real salvo /sala (proyección, sin chrome). */
export function AppShell() {
  const { usuario } = useUsuarioActual()
  const navigate = useNavigate()

  async function cerrarSesion() {
    await apiFetch('/api/logout', { method: 'POST' })
    navigate('/login', { replace: true })
  }

  return (
    <div className="min-h-svh bg-background">
      <header className="sticky top-0 z-20 border-b border-border bg-background/85 backdrop-blur-md">
        <div className="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">
          <Link to="/sesiones" className="flex flex-shrink-0 items-center gap-2.5">
            <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-primary-foreground">
              <Scale className="h-4.5 w-4.5" />
            </span>
            <span className="text-lg font-semibold leading-none text-foreground">Puntos de Sala</span>
          </Link>

          <nav className="flex flex-shrink-0 items-center gap-1">
            {ENLACES.map((enlace) => (
              <NavLink
                key={enlace.ruta}
                to={enlace.ruta}
                className={({ isActive }) =>
                  cn(
                    'hidden items-center rounded-lg px-3 py-1.5 text-sm font-medium transition-colors md:inline-flex',
                    isActive ? 'bg-foreground/10 text-foreground' : 'text-muted-foreground hover:bg-foreground/5 hover:text-foreground',
                  )
                }
              >
                {enlace.etiqueta}
              </NavLink>
            ))}
            {usuario?.rol === 'admin' && (
              <NavLink
                to="/admin"
                className={({ isActive }) =>
                  cn(
                    'hidden items-center rounded-lg px-3 py-1.5 text-sm font-medium transition-colors md:inline-flex',
                    isActive ? 'bg-primary text-primary-foreground' : 'text-muted-foreground hover:bg-foreground/5 hover:text-foreground',
                  )
                }
              >
                Administración
              </NavLink>
            )}

            {usuario && (
              <div className="ml-2 hidden items-center gap-2 border-l border-border pl-3 lg:flex">
                <span className="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-muted text-xs font-semibold text-muted-foreground">
                  {usuario.nombre.charAt(0).toUpperCase()}
                </span>
                <span className="text-sm leading-tight text-muted-foreground">
                  <span className="block font-medium text-foreground">{usuario.nombre}</span>
                  {usuario.despacho && <span className="block text-xs text-muted-foreground">{usuario.despacho.nombre}</span>}
                </span>
              </div>
            )}

            <Button variant="ghost" size="sm" className="ml-1" onClick={cerrarSesion} title="Cerrar sesión">
              <LogOut className="h-4 w-4" />
              <span className="hidden sm:inline">Salir</span>
            </Button>
          </nav>
        </div>
      </header>

      <div className="mx-auto max-w-6xl px-4 py-8">
        <Outlet />
      </div>
    </div>
  )
}
