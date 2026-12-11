import { useEffect, useState } from 'react'
import { toast } from 'sonner'
import type { ColumnDef } from '@tanstack/react-table'
import { apiFetch, mensajeError } from '@/lib/api'
import { fechaSalaComoLocal } from '@/lib/fecha'
import { useConfirm } from '@/components/ConfirmDialog'
import { DataTable } from '@/components/ui/data-table'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import type { Sesion } from '@/lib/api-types'

/** Puerto de admin/sesiones/index.blade.php. */
export function AdminSesionesPage() {
  const [sesiones, setSesiones] = useState<Sesion[]>([])
  const [cargando, setCargando] = useState(true)
  const confirmar = useConfirm()

  function cargar() {
    setCargando(true)
    apiFetch('/api/admin/sesiones')
      .then((r) => r.json())
      .then((datos) => setSesiones(datos.sesiones))
      .finally(() => setCargando(false))
  }

  useEffect(cargar, [])

  function formatearFecha(sesion: Sesion) {
    return fechaSalaComoLocal(sesion.fecha_sala).toLocaleDateString('es-CO', {
      day: 'numeric',
      month: 'long',
      year: 'numeric',
    })
  }

  async function cerrar(sesion: Sesion) {
    const confirmado = await confirmar({
      titulo: 'Forzar cierre de sesión',
      mensaje: `¿Cerrar la sesión del ${formatearFecha(sesion)}? Se abrirá la siguiente sesión automáticamente.`,
      textoConfirmar: 'Cerrar sesión',
      peligroso: true,
    })
    if (!confirmado) return

    const respuesta = await apiFetch(`/api/admin/sesiones/${sesion.id}/cerrar`, { method: 'POST' })
    if (!respuesta.ok) {
      toast.error(await mensajeError(respuesta, 'No se pudo cerrar la sesión.'))
      return
    }
    toast.success('Sesión cerrada y la siguiente quedó abierta.')
    cargar()
  }

  async function reabrir(sesion: Sesion) {
    const confirmado = await confirmar({
      titulo: 'Reabrir sesión',
      mensaje: `¿Reabrir la sesión del ${formatearFecha(sesion)}? Si hay otra sesión abierta, se cerrará primero.`,
      textoConfirmar: 'Reabrir',
    })
    if (!confirmado) return

    const respuesta = await apiFetch(`/api/admin/sesiones/${sesion.id}/reabrir`, { method: 'POST' })
    if (!respuesta.ok) {
      toast.error(await mensajeError(respuesta, 'No se pudo reabrir la sesión.'))
      return
    }
    toast.success('Sesión reabierta.')
    cargar()
  }

  const columnas: ColumnDef<Sesion>[] = [
    {
      id: 'fecha',
      header: 'Fecha',
      cell: ({ row }) => formatearFecha(row.original),
    },
    {
      id: 'estado',
      header: 'Estado',
      cell: ({ row }) => (
        <Badge variant={row.original.estado === 'abierta' ? 'default' : 'outline'}>
          {row.original.estado === 'abierta' ? 'Abierta' : 'Cerrada'}
        </Badge>
      ),
    },
    {
      id: 'acciones',
      header: '',
      cell: ({ row }) =>
        row.original.estado === 'abierta' ? (
          <div className="flex justify-end">
            <Button variant="destructive" size="sm" onClick={() => cerrar(row.original)}>
              Forzar cierre
            </Button>
          </div>
        ) : (
          <div className="flex justify-end">
            <Button variant="outline" size="sm" onClick={() => reabrir(row.original)}>
              Reabrir
            </Button>
          </div>
        ),
    },
  ]

  return (
    <div className="space-y-4">
      <h1 className="text-xl font-semibold text-foreground">Sesiones</h1>
      {cargando ? (
        <p className="text-sm text-muted-foreground">Cargando…</p>
      ) : (
        <DataTable columns={columnas} data={sesiones} emptyMessage="Sin sesiones todavía." />
      )}
    </div>
  )
}
