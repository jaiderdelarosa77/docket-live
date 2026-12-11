import { useEffect, useState } from 'react'
import { GripVertical, Plus, Trash2 } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { useBloqueoFila } from '@/hooks/useBloqueoFila'
import { useReordenableDragDrop } from '@/hooks/useReordenableDragDrop'
import { useConfirm } from '@/components/ConfirmDialog'
import { FilaEditable } from '@/components/sesiones/FilaEditable'
import { Table, TableBody, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import type { ConfigTabla, Punto, PuntoFila } from '@/lib/api-types'

interface PuntoSierjuProps {
  punto: Punto
  configSierju: ConfigTabla
  colorTexto: string
  onEliminarPunto: () => void
  onGripDragStart: () => void
  onRowDragOver: (evento: React.DragEvent) => void
  onRowDrop: () => void
  onRowDragEnd: () => void
}

/** Puerto de _punto-sierju-editable.blade.php — tabla embebida dentro de una sección de texto. */
export function PuntoSierju({
  punto,
  configSierju,
  colorTexto,
  onEliminarPunto,
  onGripDragStart,
  onRowDragOver,
  onRowDrop,
  onRowDragEnd,
}: PuntoSierjuProps) {
  const [filas, setFilas] = useState<PuntoFila[]>(punto.filas)
  const confirmar = useConfirm()
  const { containerRef, bloqueoActivo, ocupadoPor, manejarFoco, manejarDesenfoque, reintentar } = useBloqueoFila(
    punto.id,
    setFilas,
  )

  useEffect(() => {
    setFilas(punto.filas)
  }, [punto.filas])

  const { orden, onDragStart, onDragOverItem, onDrop, onDragEnd } = useReordenableDragDrop(
    filas,
    (f) => f.id,
    async (idsEnOrden) => {
      const respuesta = await apiFetch(`/api/puntos/${punto.id}/filas/reordenar`, {
        method: 'PATCH',
        body: JSON.stringify({ orden: idsEnOrden }),
      })
      if (respuesta.ok) {
        const datos = await respuesta.json()
        setFilas(datos.filas)
      }
    },
  )

  async function agregarFila() {
    const respuesta = await apiFetch(`/api/puntos/${punto.id}/filas`, { method: 'POST' })
    if (!respuesta.ok) return
    const datos = await respuesta.json()
    setFilas((actual) => [...actual, datos.fila])
  }

  async function eliminarFila(filaId: number) {
    const respuesta = await apiFetch(`/api/filas/${filaId}`, { method: 'DELETE' })
    if (!respuesta.ok) return
    const datos = await respuesta.json()
    setFilas(datos.filas)
  }

  return (
    <div
      className="rounded-r-xl border-l-[3px] border-primary/40 bg-primary/5 p-3.5"
      onDragOver={onRowDragOver}
      onDrop={onRowDrop}
      onDragEnd={onRowDragEnd}
    >
      <div className="mb-2.5 flex items-center justify-between">
        <span className={`text-xs font-semibold ${colorTexto}`}>{punto.etiqueta} — SIERJU</span>
        <div className="flex items-center gap-3">
          <span className="cursor-grab text-muted-foreground/50 hover:text-muted-foreground" draggable onDragStart={onGripDragStart} title="Arrastrar para reordenar">
            <GripVertical className="h-4 w-4" />
          </span>
          <button
            type="button"
            onClick={async () => {
              const confirmado = await confirmar({
                titulo: 'Eliminar punto',
                mensaje: '¿Eliminar este punto SIERJU? Esta acción no se puede deshacer.',
                textoConfirmar: 'Eliminar',
                peligroso: true,
              })
              if (confirmado) onEliminarPunto()
            }}
            className="text-muted-foreground/50 transition-colors hover:text-destructive"
            title="Eliminar punto"
          >
            <Trash2 className="h-4 w-4" />
          </button>
        </div>
      </div>

      {ocupadoPor && (
        <p className="mb-2.5 inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs text-amber-800">
          {ocupadoPor} está editando esto ahora mismo.
          <button type="button" onClick={reintentar} className="ml-1 font-semibold underline">
            Reintentar
          </button>
        </p>
      )}

      <div className="mb-2.5 flex justify-end">
        <button
          type="button"
          onClick={agregarFila}
          disabled={!!ocupadoPor}
          className="inline-flex items-center gap-1 rounded-full border border-border bg-background px-3 py-1 text-xs font-medium hover:bg-muted disabled:opacity-50"
        >
          <Plus className="h-3.5 w-3.5" />
          Agregar fila
        </button>
      </div>

      {orden.length === 0 ? (
        <p className="text-sm italic text-muted-foreground">Sin filas todavía.</p>
      ) : (
        <div
          ref={(el) => {
            containerRef.current = el
          }}
          className="overflow-x-auto rounded-xl border border-border bg-background"
          onFocus={manejarFoco}
          onBlur={manejarDesenfoque}
        >
          <Table>
            <TableHeader>
              <TableRow>
                {configSierju.columnas.map((columna) => (
                  <TableHead key={columna.clave}>{columna.etiqueta}</TableHead>
                ))}
                <TableHead />
              </TableRow>
            </TableHeader>
            <TableBody>
              {orden.map((fila) => (
                <FilaEditable
                  key={fila.id}
                  fila={fila}
                  config={configSierju}
                  deshabilitada={!bloqueoActivo && !!ocupadoPor}
                  onEliminar={eliminarFila}
                  onGripDragStart={() => onDragStart(fila.id)}
                  onRowDragOver={(e) => onDragOverItem(e, fila.id)}
                  onRowDrop={onDrop}
                  onRowDragEnd={onDragEnd}
                  onCampoFoco={manejarFoco}
                  onCampoDesenfoque={manejarDesenfoque}
                />
              ))}
            </TableBody>
          </Table>
        </div>
      )}
    </div>
  )
}
