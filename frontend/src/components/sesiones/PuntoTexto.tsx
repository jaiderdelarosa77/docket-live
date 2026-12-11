import { useEffect, useState } from 'react'
import { GripVertical, Trash2 } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { useConfirm } from '@/components/ConfirmDialog'
import { CollaborativeEditor } from '@/components/CollaborativeEditor'
import type { Punto, Usuario } from '@/lib/api-types'

interface PuntoTextoProps {
  punto: Punto
  usuario: Usuario
  colorTexto: string
  onEliminar: () => void
  onGripDragStart: () => void
  onRowDragOver: (evento: React.DragEvent) => void
  onRowDrop: () => void
  onRowDragEnd: () => void
}

/**
 * Punto de texto del propio despacho — editable vía CollaborativeEditor
 * (Yjs/Hocuspocus, Fase 2). Ya no necesita el lock pesimista que tenía
 * _punto-editable.blade.php: la sincronización CRDT reemplaza por completo
 * ese sistema para contenido de texto.
 */
export function PuntoTexto({
  punto,
  usuario,
  colorTexto,
  onEliminar,
  onGripDragStart,
  onRowDragOver,
  onRowDrop,
  onRowDragEnd,
}: PuntoTextoProps) {
  const [token, setToken] = useState<string | null>(null)
  const [error, setError] = useState<string | null>(null)
  const confirmar = useConfirm()

  useEffect(() => {
    let cancelado = false

    apiFetch(`/api/puntos/${punto.id}/token-colaboracion`, { method: 'POST' })
      .then(async (respuesta) => {
        if (!respuesta.ok) {
          const datos = await respuesta.json().catch(() => ({}))
          throw new Error(datos.message ?? 'No se pudo abrir el editor.')
        }
        return respuesta.json()
      })
      .then((datos) => !cancelado && setToken(datos.token))
      .catch((err) => !cancelado && setError(err.message))

    return () => {
      cancelado = true
    }
  }, [punto.id])

  async function eliminar() {
    const confirmado = await confirmar({
      titulo: 'Eliminar punto',
      mensaje: '¿Eliminar este punto? Esta acción no se puede deshacer.',
      textoConfirmar: 'Eliminar',
      peligroso: true,
    })
    if (confirmado) onEliminar()
  }

  return (
    <div
      className="flex items-start gap-3 rounded-r-xl border-l-[3px] border-primary/40 bg-primary/5 p-3.5"
      onDragOver={onRowDragOver}
      onDrop={onRowDrop}
      onDragEnd={onRowDragEnd}
    >
      <span
        className="mt-1 cursor-grab select-none text-muted-foreground/50 hover:text-muted-foreground"
        draggable
        onDragStart={onGripDragStart}
        title="Arrastrar para reordenar"
      >
        <GripVertical className="h-4 w-4" />
      </span>
      <div className="min-w-0 flex-1">
        <span className={`text-xs font-semibold ${colorTexto}`}>{punto.etiqueta}</span>
        {error ? (
          <p className="mt-1 text-sm text-destructive">{error}</p>
        ) : !token ? (
          <p className="mt-1 text-sm text-muted-foreground">Cargando editor…</p>
        ) : (
          <div className="mt-1.5">
            <CollaborativeEditor puntoId={punto.id} token={token} usuario={usuario} />
          </div>
        )}
      </div>
      <button
        type="button"
        onClick={eliminar}
        className="mt-1 text-muted-foreground/50 transition-colors hover:text-destructive"
        title="Eliminar punto"
      >
        <Trash2 className="h-4 w-4" />
      </button>
    </div>
  )
}
