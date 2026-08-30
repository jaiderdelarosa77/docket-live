import { useState } from 'react'
import { Plus } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { useBloqueoFila } from '@/hooks/useBloqueoFila'
import { useReordenableDragDrop } from '@/hooks/useReordenableDragDrop'
import { coloresDespacho } from '@/lib/despacho-colors'
import { FilaEditable } from '@/components/sesiones/FilaEditable'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import type { ConfigTabla, Punto, PuntoFila, Usuario } from '@/lib/api-types'

interface SeccionTablaEditableProps {
  seccionId: number
  puntos: Punto[]
  config: ConfigTabla
  usuario: Usuario
}

/** Puerto de sesiones/partials/seccion-tabla.blade.php (tabla_vigilancias: un contenedor por despacho). */
export function SeccionTablaEditable({ seccionId, puntos, config, usuario }: SeccionTablaEditableProps) {
  const contenedorInicial = puntos.find((p) => p.despacho_id === usuario.despacho_id)
  const [puntoIdPropio, setPuntoIdPropio] = useState<number | null>(contenedorInicial?.id ?? null)
  const [filas, setFilas] = useState<PuntoFila[]>(contenedorInicial?.filas ?? [])

  const otros = puntos.filter((p) => p.despacho_id !== usuario.despacho_id && p.filas.length > 0)
  const misColores = usuario.despacho ? coloresDespacho(usuario.despacho.codigo) : coloresDespacho('')

  const { containerRef, bloqueoActivo, ocupadoPor, manejarFoco, manejarDesenfoque, reintentar } = useBloqueoFila(
    puntoIdPropio,
    setFilas,
  )

  const { orden, onDragStart, onDragOverItem, onDrop, onDragEnd } = useReordenableDragDrop(
    filas,
    (f) => f.id,
    async (idsEnOrden) => {
      const respuesta = await apiFetch(`/api/secciones/${seccionId}/filas/reordenar`, {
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
    const respuesta = await apiFetch(`/api/secciones/${seccionId}/filas`, { method: 'POST' })
    if (!respuesta.ok) return
    const datos = await respuesta.json()
    setPuntoIdPropio(datos.fila.punto_id)
    setFilas((actual) => [...actual, datos.fila])
  }

  async function eliminarFila(filaId: number) {
    const respuesta = await apiFetch(`/api/filas/${filaId}`, { method: 'DELETE' })
    if (!respuesta.ok) return
    const datos = await respuesta.json()
    setFilas(datos.filas)
  }

  return (
    <div className="space-y-8">
      {usuario.despacho_id && (
        <div>
          <div className="mb-2.5 flex items-center justify-between">
            <span className={`inline-flex rounded-full px-2.5 py-1 text-xs font-medium ${misColores.insignia}`}>
              {usuario.despacho?.nombre ?? 'Mi despacho'} (tú)
            </span>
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

          {ocupadoPor && (
            <p className="mb-2.5 inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs text-amber-800">
              {ocupadoPor} está editando esta tabla ahora mismo.
              <button type="button" onClick={reintentar} className="ml-1 font-semibold underline">
                Reintentar
              </button>
            </p>
          )}

          {orden.length === 0 ? (
            <p className="text-sm italic text-muted-foreground">Sin puntos para esta sesión.</p>
          ) : (
            <div
              ref={(el) => {
                containerRef.current = el
              }}
              className={`overflow-x-auto rounded-xl border bg-background ${misColores.borde}`}
              onFocus={manejarFoco}
              onBlur={manejarDesenfoque}
            >
              <Table>
                <TableHeader>
                  <TableRow>
                    {config.columnas.map((columna) => (
                      <TableHead key={columna.clave}>{columna.etiqueta}</TableHead>
                    ))}
                    {config.campo_decision && <TableHead>{config.campo_decision.etiqueta}</TableHead>}
                    <TableHead />
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {orden.map((fila) => (
                    <FilaEditable
                      key={fila.id}
                      fila={fila}
                      config={config}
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
      )}

      {otros.map((punto) => {
        const colores = coloresDespacho(punto.despacho?.codigo ?? '')
        const columnas = config.campo_decision ? [...config.columnas, config.campo_decision] : config.columnas

        return (
          <div key={punto.id}>
            <span className={`mb-2.5 inline-flex rounded-full px-2.5 py-1 text-xs font-medium ${colores.insignia}`}>
              {punto.despacho?.nombre ?? 'Despacho'}
            </span>
            <div className={`overflow-x-auto rounded-xl border bg-background ${colores.borde}`}>
              <Table>
                <TableHeader>
                  <TableRow>
                    {columnas.map((columna) => (
                      <TableHead key={columna.clave}>{columna.etiqueta}</TableHead>
                    ))}
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {punto.filas.map((fila) => (
                    <TableRow key={fila.id}>
                      {columnas.map((columna) => (
                        <TableCell key={columna.clave}>{fila.datos[columna.clave] ?? ''}</TableCell>
                      ))}
                    </TableRow>
                  ))}
                </TableBody>
              </Table>
            </div>
          </div>
        )
      })}

      {!usuario.despacho_id && otros.length === 0 && (
        <p className="text-sm italic text-muted-foreground">Sin puntos para esta sesión.</p>
      )}
    </div>
  )
}
