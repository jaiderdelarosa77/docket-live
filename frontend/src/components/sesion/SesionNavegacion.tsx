import { useNavigate } from 'react-router-dom'
import { ChevronLeft, ChevronRight } from 'lucide-react'
import { cn } from '@/lib/utils'
import { fechaSalaComoLocal } from '@/lib/fecha'
import type { Sesion, Navegacion } from '@/lib/api-types'

interface SesionNavegacionProps {
  sesion: Sesion | null
  navegacion: Navegacion
  rutaSesion: (sesion: Sesion) => string
  variante?: 'claro' | 'oscuro'
}

/**
 * Barra de navegación histórica: flechas anterior/siguiente + selector de
 * fecha. Puerto directo de _navegacion-sesiones.blade.php — compartida entre
 * Vista de sala y Sesiones (Fase 4, Paso 2).
 */
export function SesionNavegacion({ sesion, navegacion, rutaSesion, variante = 'claro' }: SesionNavegacionProps) {
  const navigate = useNavigate()
  const oscuro = variante === 'oscuro'

  if (navegacion.todas_las_sesiones.length === 0) {
    return null
  }

  const claseBoton = oscuro
    ? 'bg-white/10 hover:bg-white/15 text-white border border-white/10'
    : 'bg-background border border-border text-foreground hover:bg-muted'
  const claseInerte = oscuro ? 'text-white/25' : 'text-muted-foreground/50'
  const claseSelect = oscuro
    ? 'bg-white/10 text-white border-white/10'
    : 'bg-background text-foreground border-border'

  return (
    <div className="flex flex-wrap items-center gap-2 text-sm">
      {navegacion.sesion_anterior ? (
        <a
          href={rutaSesion(navegacion.sesion_anterior)}
          onClick={(e) => {
            e.preventDefault()
            navigate(rutaSesion(navegacion.sesion_anterior!))
          }}
          className={cn('inline-flex items-center gap-1 rounded-full px-3 py-1.5 font-medium transition-colors', claseBoton)}
        >
          <ChevronLeft className="h-3.5 w-3.5" />
          Sesión anterior
        </a>
      ) : (
        <span className={cn('inline-flex select-none items-center gap-1 rounded-full px-3 py-1.5', claseInerte)}>
          <ChevronLeft className="h-3.5 w-3.5" />
          Sesión anterior
        </span>
      )}

      <select
        value={sesion ? rutaSesion(sesion) : ''}
        onChange={(e) => navigate(e.target.value)}
        className={cn('rounded-full border py-1.5 pl-3 pr-7 text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-ring', claseSelect)}
      >
        {navegacion.todas_las_sesiones.map((s) => (
          <option key={s.id} value={rutaSesion(s)} className="text-foreground">
            {fechaSalaComoLocal(s.fecha_sala).toLocaleDateString('es-CO')}
            {s.estado === 'abierta' ? ' · activa' : ''}
          </option>
        ))}
      </select>

      {navegacion.sesion_siguiente ? (
        <a
          href={rutaSesion(navegacion.sesion_siguiente)}
          onClick={(e) => {
            e.preventDefault()
            navigate(rutaSesion(navegacion.sesion_siguiente!))
          }}
          className={cn('inline-flex items-center gap-1 rounded-full px-3 py-1.5 font-medium transition-colors', claseBoton)}
        >
          Sesión siguiente
          <ChevronRight className="h-3.5 w-3.5" />
        </a>
      ) : (
        <span className={cn('inline-flex select-none items-center gap-1 rounded-full px-3 py-1.5', claseInerte)}>
          Sesión siguiente
          <ChevronRight className="h-3.5 w-3.5" />
        </span>
      )}
    </div>
  )
}
