import { useEffect, useState } from 'react'
import { toast } from 'sonner'
import type { ColumnDef } from '@tanstack/react-table'
import { apiFetch, mensajeError } from '@/lib/api'
import { useConfirm } from '@/components/ConfirmDialog'
import { DataTable } from '@/components/ui/data-table'
import { Button } from '@/components/ui/button'
import type { BloqueoAdmin } from '@/lib/api-types'

/** Puerto de admin/bloqueos/index.blade.php. */
export function AdminBloqueosPage() {
  const [puntos, setPuntos] = useState<BloqueoAdmin[]>([])
  const [cargando, setCargando] = useState(true)
  const confirmar = useConfirm()

  function cargar() {
    setCargando(true)
    apiFetch('/api/admin/bloqueos')
      .then((r) => r.json())
      .then((datos) => setPuntos(datos.puntos))
      .finally(() => setCargando(false))
  }

  useEffect(cargar, [])

  async function liberar(bloqueo: BloqueoAdmin) {
    const confirmado = await confirmar({
      titulo: 'Liberar bloqueo',
      mensaje: `¿Liberar el bloqueo de "${bloqueo.seccion_codigo}" (${bloqueo.despacho_nombre})?`,
      textoConfirmar: 'Liberar',
      peligroso: true,
    })
    if (!confirmado) return

    const respuesta = await apiFetch(`/api/admin/bloqueos/${bloqueo.punto_id}`, { method: 'DELETE' })
    if (!respuesta.ok) {
      toast.error(await mensajeError(respuesta, 'No se pudo liberar el bloqueo.'))
      return
    }
    toast.success('Bloqueo liberado.')
    cargar()
  }

  const columnas: ColumnDef<BloqueoAdmin>[] = [
    {
      id: 'sesion',
      header: 'Sesión',
      cell: ({ row }) => new Date(`${row.original.sesion_fecha}T00:00:00`).toLocaleDateString('es-CO'),
    },
    { accessorKey: 'seccion_codigo', header: 'Sección' },
    { accessorKey: 'despacho_nombre', header: 'Despacho' },
    { accessorKey: 'bloqueado_por_nombre', header: 'Bloqueado por' },
    {
      id: 'vence',
      header: 'Vence',
      cell: ({ row }) => new Date(row.original.bloqueado_hasta).toLocaleTimeString('es-CO'),
    },
    {
      id: 'acciones',
      header: '',
      cell: ({ row }) => (
        <div className="flex justify-end">
          <Button variant="destructive" size="sm" onClick={() => liberar(row.original)}>
            Liberar
          </Button>
        </div>
      ),
    },
  ]

  return (
    <div className="space-y-4">
      <h1 className="text-xl font-semibold text-foreground">Bloqueos activos</h1>
      {cargando ? (
        <p className="text-sm text-muted-foreground">Cargando…</p>
      ) : (
        <DataTable columns={columnas} data={puntos} emptyMessage="No hay bloqueos activos en este momento." />
      )}
    </div>
  )
}
