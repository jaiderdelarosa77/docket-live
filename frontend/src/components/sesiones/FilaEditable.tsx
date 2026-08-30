import { useEffect, useRef, useState } from 'react'
import { GripVertical, Trash2 } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { useConfirm } from '@/components/ConfirmDialog'
import { TableCell, TableRow } from '@/components/ui/table'
import type { ColumnaTabla, ConfigTabla, PuntoFila } from '@/lib/api-types'

const ESPERA_AUTOGUARDADO_MS = 2500

type EstadoGuardado = 'idle' | 'pendiente' | 'guardando' | 'guardado' | 'error'

interface FilaEditableProps {
  fila: PuntoFila
  config: ConfigTabla
  deshabilitada: boolean
  onEliminar: (filaId: number) => void
  onGripDragStart: () => void
  onRowDragOver: (evento: React.DragEvent) => void
  onRowDrop: () => void
  onRowDragEnd: () => void
  onCampoFoco: () => void
  onCampoDesenfoque: () => void
}

/** Puerto de _campos-fila.blade.php + _fila-editable.blade.php + el autoguardado de filas.js. */
export function FilaEditable({
  fila,
  config,
  deshabilitada,
  onEliminar,
  onGripDragStart,
  onRowDragOver,
  onRowDrop,
  onRowDragEnd,
  onCampoFoco,
  onCampoDesenfoque,
}: FilaEditableProps) {
  const [datos, setDatos] = useState<Record<string, string>>(fila.datos)
  const [estado, setEstado] = useState<EstadoGuardado>('idle')
  const timeoutRef = useRef<ReturnType<typeof setTimeout> | null>(null)
  const confirmar = useConfirm()

  useEffect(() => {
    setDatos(fila.datos)
  }, [fila.datos])

  async function guardar(datosActuales: Record<string, string>) {
    setEstado('guardando')
    try {
      const respuesta = await apiFetch(`/api/filas/${fila.id}`, {
        method: 'PUT',
        body: JSON.stringify({ datos: datosActuales }),
      })
      if (!respuesta.ok) {
        setEstado('error')
        return
      }
      setEstado('guardado')
      setTimeout(() => setEstado((actual) => (actual === 'guardado' ? 'idle' : actual)), 2000)
    } catch {
      setEstado('error')
    }
  }

  function actualizarCampo(clave: string, valor: string) {
    const nuevosDatos = { ...datos, [clave]: valor }
    setDatos(nuevosDatos)
    setEstado('pendiente')

    if (timeoutRef.current) clearTimeout(timeoutRef.current)
    timeoutRef.current = setTimeout(() => guardar(nuevosDatos), ESPERA_AUTOGUARDADO_MS)
  }

  async function eliminar() {
    const confirmado = await confirmar({
      titulo: 'Eliminar fila',
      mensaje: '¿Eliminar esta fila? Esta acción no se puede deshacer.',
      textoConfirmar: 'Eliminar',
      peligroso: true,
    })
    if (confirmado) onEliminar(fila.id)
  }

  const columnas = config.campo_decision ? [...config.columnas, config.campo_decision] : config.columnas

  return (
    <TableRow onDragOver={onRowDragOver} onDrop={onRowDrop} onDragEnd={onRowDragEnd}>
      {columnas.map((columna) => (
        <TableCell key={columna.clave}>
          <CampoFila
            columna={columna}
            valor={datos[columna.clave] ?? ''}
            deshabilitada={deshabilitada}
            onChange={(valor) => actualizarCampo(columna.clave, valor)}
            onFocus={onCampoFoco}
            onBlur={onCampoDesenfoque}
          />
        </TableCell>
      ))}
      <TableCell>
        <div className="flex items-center gap-2.5 whitespace-nowrap">
          <span
            className="cursor-grab text-muted-foreground/40 hover:text-muted-foreground"
            draggable={!deshabilitada}
            onDragStart={onGripDragStart}
            title="Arrastrar para reordenar"
          >
            <GripVertical className="h-4 w-4" />
          </span>
          <span className="text-xs italic text-muted-foreground">
            {estado === 'pendiente' && 'Cambios sin guardar…'}
            {estado === 'guardando' && 'Guardando…'}
            {estado === 'guardado' && 'Guardado'}
            {estado === 'error' && 'Error al guardar'}
          </span>
          <button
            type="button"
            onClick={eliminar}
            disabled={deshabilitada}
            className="text-muted-foreground/50 transition-colors hover:text-destructive disabled:opacity-40"
            title="Eliminar fila"
          >
            <Trash2 className="h-4 w-4" />
          </button>
        </div>
      </TableCell>
    </TableRow>
  )
}

interface CampoFilaProps {
  columna: ColumnaTabla
  valor: string
  deshabilitada: boolean
  onChange: (valor: string) => void
  onFocus: () => void
  onBlur: () => void
}

function CampoFila({ columna, valor, deshabilitada, onChange, onFocus, onBlur }: CampoFilaProps) {
  const esCodigo = columna.clave === 'radicado' || columna.clave === 'no_proceso'
  const clase = `w-full rounded-md border border-input bg-background px-2 py-1.5 text-sm disabled:opacity-60 ${esCodigo ? 'font-mono' : ''}`

  if (columna.tipo === 'fecha') {
    return (
      <input
        type="date"
        className={clase}
        value={valor}
        disabled={deshabilitada}
        onChange={(e) => onChange(e.target.value)}
        onFocus={onFocus}
        onBlur={onBlur}
      />
    )
  }

  if (columna.tipo === 'seleccion') {
    return (
      <select className={clase} value={valor} disabled={deshabilitada} onChange={(e) => onChange(e.target.value)} onFocus={onFocus} onBlur={onBlur}>
        <option value="">—</option>
        {columna.opciones?.map((opcion) => (
          <option key={opcion} value={opcion}>
            {opcion}
          </option>
        ))}
      </select>
    )
  }

  if (columna.tipo === 'texto_largo') {
    return (
      <textarea
        rows={2}
        className={clase}
        value={valor}
        disabled={deshabilitada}
        onChange={(e) => onChange(e.target.value)}
        onFocus={onFocus}
        onBlur={onBlur}
      />
    )
  }

  return (
    <input
      type="text"
      className={clase}
      value={valor}
      disabled={deshabilitada}
      onChange={(e) => onChange(e.target.value)}
      onFocus={onFocus}
      onBlur={onBlur}
    />
  )
}
