import { useEffect, useRef, useState } from 'react'
import { apiFetch } from '@/lib/api'
import type { PuntoFila } from '@/lib/api-types'

const INTERVALO_HEARTBEAT_MS = 10000

/**
 * Lock pesimista corto para un contenedor de filas (tabla de vigilancias o
 * SIERJU) — Fase 2 de MIGRACION.md decidió no reemplazarlo por CRDT.
 * Versión simplificada permitida explícitamente por el propio documento: sin
 * WebSocket, solo REST (tomar al enfocar, heartbeat, liberar al desenfocar).
 * Puerto de resources/js/{bloqueo,filas}.js, sin la parte de notificación en
 * vivo vía Reverb.
 */
export function useBloqueoFila(puntoId: number | null, alSincronizar?: (filas: PuntoFila[]) => void) {
  const containerRef = useRef<HTMLElement | null>(null)
  const [bloqueoActivo, setBloqueoActivo] = useState(false)
  const [ocupadoPor, setOcupadoPor] = useState<string | null>(null)
  const heartbeatRef = useRef<ReturnType<typeof setInterval> | null>(null)
  const colaRef = useRef<Promise<void>>(Promise.resolve())

  function detenerHeartbeat() {
    if (heartbeatRef.current) {
      clearInterval(heartbeatRef.current)
      heartbeatRef.current = null
    }
  }

  useEffect(() => () => detenerHeartbeat(), [])

  function encolar(tarea: () => Promise<void>): Promise<void> {
    const siguiente = colaRef.current.then(tarea, tarea)
    colaRef.current = siguiente.catch(() => {})
    return siguiente
  }

  async function tomar(): Promise<void> {
    if (!puntoId) return

    const respuesta = await apiFetch(`/api/puntos/${puntoId}/bloqueo`, { method: 'POST' })

    if (!respuesta.ok) {
      const datos = await respuesta.json().catch(() => ({}))
      setBloqueoActivo(false)
      setOcupadoPor(datos.bloqueado_por_nombre ?? 'Otro usuario')
      return
    }

    const datos = await respuesta.json()
    if (datos.filas) alSincronizar?.(datos.filas)
    setOcupadoPor(null)
    setBloqueoActivo(true)
    detenerHeartbeat()
    heartbeatRef.current = setInterval(async () => {
      const r = await apiFetch(`/api/puntos/${puntoId}/bloqueo`, { method: 'POST' })
      if (!r.ok) {
        detenerHeartbeat()
        setBloqueoActivo(false)
        const d = await r.json().catch(() => ({}))
        setOcupadoPor(d.bloqueado_por_nombre ?? 'Otro usuario')
      }
    }, INTERVALO_HEARTBEAT_MS)
  }

  async function liberar(): Promise<void> {
    if (!puntoId) return
    detenerHeartbeat()
    setBloqueoActivo(false)
    await apiFetch(`/api/puntos/${puntoId}/bloqueo`, { method: 'DELETE' }).catch(() => {})
  }

  function manejarFoco() {
    if (bloqueoActivo) return
    encolar(tomar)
  }

  function manejarDesenfoque() {
    setTimeout(() => {
      if (containerRef.current && !containerRef.current.contains(document.activeElement)) {
        encolar(liberar)
      }
    }, 0)
  }

  return {
    containerRef,
    bloqueoActivo,
    ocupadoPor,
    manejarFoco,
    manejarDesenfoque,
    reintentar: () => encolar(tomar),
  }
}
