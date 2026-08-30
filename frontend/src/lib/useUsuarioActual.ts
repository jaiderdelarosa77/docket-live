import { useEffect, useState } from 'react'
import { apiFetch } from '@/lib/api'
import type { Usuario } from '@/lib/api-types'

interface EstadoUsuarioActual {
  usuario: Usuario | null
  cargando: boolean
}

/** Quién soy — necesario para decidir qué contenido es editable (mismo despacho_id). */
export function useUsuarioActual(): EstadoUsuarioActual {
  const [usuario, setUsuario] = useState<Usuario | null>(null)
  const [cargando, setCargando] = useState(true)

  useEffect(() => {
    apiFetch('/api/me')
      .then(async (respuesta) => {
        if (!respuesta.ok) return null
        const datos = await respuesta.json()
        return datos.usuario as Usuario
      })
      .then(setUsuario)
      .finally(() => setCargando(false))
  }, [])

  return { usuario, cargando }
}
