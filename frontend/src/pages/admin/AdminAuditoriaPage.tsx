import { useEffect, useState } from 'react'
import type { ColumnDef } from '@tanstack/react-table'
import { apiFetch } from '@/lib/api'
import { fechaSalaComoLocal } from '@/lib/fecha'
import { DataTable } from '@/components/ui/data-table'
import type { AuditoriaPunto, Sesion } from '@/lib/api-types'

const selectClase = 'rounded-lg border border-input bg-background px-3 py-2 text-sm'

function formatearFechaHora(valor: string) {
  return new Date(valor).toLocaleString('es-CO', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })
}

/** Puerto de admin/auditoria/index.blade.php. */
export function AdminAuditoriaPage() {
  const [sesiones, setSesiones] = useState<Sesion[]>([])
  const [sesionId, setSesionId] = useState<number | ''>('')
  const [puntos, setPuntos] = useState<AuditoriaPunto[]>([])
  const [cargando, setCargando] = useState(true)

  function cargar(idSesion?: number) {
    setCargando(true)
    const ruta = idSesion ? `/api/admin/auditoria?sesion_id=${idSesion}` : '/api/admin/auditoria'
    apiFetch(ruta)
      .then((r) => r.json())
      .then((datos) => {
        setSesiones(datos.sesiones)
        setSesionId(datos.sesion_id ?? '')
        setPuntos(datos.puntos)
      })
      .finally(() => setCargando(false))
  }

  useEffect(() => cargar(), [])

  function cambiarSesion(evento: React.ChangeEvent<HTMLSelectElement>) {
    const id = Number(evento.target.value)
    setSesionId(id)
    cargar(id)
  }

  const columnas: ColumnDef<AuditoriaPunto>[] = [
    { accessorKey: 'seccion_codigo', header: 'Sección' },
    { accessorKey: 'despacho_nombre', header: 'Despacho' },
    { accessorKey: 'numero_orden', header: '#' },
    {
      id: 'creado',
      header: 'Creado',
      cell: ({ row }) =>
        row.original.creado_por_nombre
          ? `${row.original.creado_por_nombre} · ${formatearFechaHora(row.original.creado_en)}`
          : '—',
    },
    {
      id: 'actualizado',
      header: 'Actualizado',
      cell: ({ row }) =>
        row.original.actualizado_por_nombre
          ? `${row.original.actualizado_por_nombre} · ${formatearFechaHora(row.original.actualizado_en)}`
          : '—',
    },
  ]

  return (
    <div className="space-y-4">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <h1 className="text-xl font-semibold text-foreground">Auditoría</h1>
        <select value={sesionId} onChange={cambiarSesion} className={selectClase}>
          {sesiones.map((s) => (
            <option key={s.id} value={s.id}>
              {fechaSalaComoLocal(s.fecha_sala).toLocaleDateString('es-CO', { day: 'numeric', month: 'long', year: 'numeric' })}
              {s.estado === 'cerrada' ? ' (cerrada)' : ''}
            </option>
          ))}
        </select>
      </div>

      {cargando ? (
        <p className="text-sm text-muted-foreground">Cargando…</p>
      ) : (
        <DataTable columns={columnas} data={puntos} emptyMessage="Sin puntos registrados en esta sesión." />
      )}
    </div>
  )
}
