import { useEffect, useState } from 'react'
import { Plus } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { useReordenableDragDrop } from '@/hooks/useReordenableDragDrop'
import { coloresDespacho } from '@/lib/despacho-colors'
import { PuntoTexto } from '@/components/sesiones/PuntoTexto'
import { PuntoSierju } from '@/components/sesiones/PuntoSierju'
import type { ConfigTabla, Punto, Seccion, Usuario } from '@/lib/api-types'

interface SeccionTextoEditableProps {
  seccion: Seccion
  puntos: Punto[]
  configSierju: ConfigTabla
  usuario: Usuario
}

/** Puerto de sesiones/partials/seccion-texto.blade.php. */
export function SeccionTextoEditable({ seccion, puntos, configSierju, usuario }: SeccionTextoEditableProps) {
  const [propios, setPropios] = useState<Punto[]>(() => puntos.filter((p) => p.despacho_id === usuario.despacho_id))

  useEffect(() => {
    setPropios(puntos.filter((p) => p.despacho_id === usuario.despacho_id))
  }, [puntos, usuario.despacho_id])

  const ajenosPorDespacho = agruparAjenos(puntos, usuario.despacho_id)
  const misColores = usuario.despacho ? coloresDespacho(usuario.despacho.codigo) : coloresDespacho('')

  const { orden, onDragStart, onDragOverItem, onDrop, onDragEnd } = useReordenableDragDrop(
    propios,
    (p) => p.id,
    async (idsEnOrden) => {
      const respuesta = await apiFetch('/api/puntos/reordenar', {
        method: 'PATCH',
        body: JSON.stringify({ seccion_id: seccion.id, orden: idsEnOrden }),
      })
      if (respuesta.ok) {
        const datos = await respuesta.json()
        setPropios(datos.puntos)
      }
    },
  )

  const esSeccionSierju = seccion.codigo === 'F.12'

  async function agregarPunto() {
    const respuesta = await apiFetch('/api/puntos', {
      method: 'POST',
      body: JSON.stringify({
        seccion_id: seccion.id,
        tipo_punto: esSeccionSierju ? 'tabla_sierju' : 'texto',
      }),
    })
    if (!respuesta.ok) return
    const datos = await respuesta.json()
    setPropios((actual) => [...actual, datos.punto])
  }

  async function eliminarPunto(puntoId: number) {
    const respuesta = await apiFetch(`/api/puntos/${puntoId}`, { method: 'DELETE' })
    if (!respuesta.ok) return
    const datos = await respuesta.json()
    setPropios(datos.puntos)
  }

  return (
    <div className="space-y-5">
      {usuario.despacho_id && (
        <div>
          <span className={`mb-2.5 inline-flex rounded-full px-2.5 py-1 text-xs font-medium ${misColores.insignia}`}>
            {usuario.despacho?.nombre ?? 'Mi despacho'} (tú)
          </span>

          <div className="space-y-2.5">
            {orden.map((punto) =>
              punto.tipo_punto === 'tabla_sierju' ? (
                <PuntoSierju
                  key={punto.id}
                  punto={punto}
                  configSierju={configSierju}
                  colorTexto={misColores.texto}
                  onEliminarPunto={() => eliminarPunto(punto.id)}
                  onGripDragStart={() => onDragStart(punto.id)}
                  onRowDragOver={(e) => onDragOverItem(e, punto.id)}
                  onRowDrop={onDrop}
                  onRowDragEnd={onDragEnd}
                />
              ) : (
                <PuntoTexto
                  key={punto.id}
                  punto={punto}
                  usuario={usuario}
                  colorTexto={misColores.texto}
                  onEliminar={() => eliminarPunto(punto.id)}
                  onGripDragStart={() => onDragStart(punto.id)}
                  onRowDragOver={(e) => onDragOverItem(e, punto.id)}
                  onRowDrop={onDrop}
                  onRowDragEnd={onDragEnd}
                />
              ),
            )}
          </div>

          {propios.length === 0 && <p className="my-2.5 text-sm italic text-muted-foreground">Sin puntos para esta sesión.</p>}

          <button
            type="button"
            onClick={agregarPunto}
            className="mt-2.5 inline-flex items-center gap-1 rounded-full border border-border bg-background px-3 py-1 text-xs font-medium hover:bg-muted"
          >
            <Plus className="h-3.5 w-3.5" />
            {esSeccionSierju ? 'Agregar punto SIERJU' : 'Agregar punto'}
          </button>
        </div>
      )}

      {ajenosPorDespacho.map(([despachoId, puntosDelDespacho]) => {
        const despacho = puntosDelDespacho[0].despacho
        const colores = coloresDespacho(despacho?.codigo ?? '')

        return (
          <div key={despachoId}>
            <span className={`mb-2.5 inline-flex rounded-full px-2.5 py-1 text-xs font-medium ${colores.insignia}`}>
              {despacho?.nombre ?? 'Despacho'}
            </span>
            <div className="space-y-2.5">
              {puntosDelDespacho.map((punto) =>
                punto.tipo_punto === 'tabla_sierju' ? (
                  <div key={punto.id} className={`rounded-r-xl border-l-[3px] ${colores.borde} ${colores.fondo} p-3.5`}>
                    <span className={`text-xs font-semibold ${colores.texto}`}>{punto.etiqueta} — SIERJU</span>
                    <div className="mt-2 overflow-x-auto rounded-xl border border-border bg-background">
                      <table className="w-full text-left text-sm">
                        <thead className="border-b border-border bg-muted/50">
                          <tr>
                            {configSierju.columnas.map((columna) => (
                              <th key={columna.clave} className="px-3 py-2 font-medium text-muted-foreground">
                                {columna.etiqueta}
                              </th>
                            ))}
                          </tr>
                        </thead>
                        <tbody className="divide-y divide-border">
                          {punto.filas.map((fila) => (
                            <tr key={fila.id}>
                              {configSierju.columnas.map((columna) => (
                                <td key={columna.clave} className="px-3 py-2">
                                  {fila.datos[columna.clave] ?? ''}
                                </td>
                              ))}
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  </div>
                ) : (
                  <div key={punto.id} className={`flex items-start gap-2.5 rounded-r-xl border-l-[3px] ${colores.borde} ${colores.fondo} p-3.5`}>
                    <div className="min-w-0 flex-1">
                      <span className={`text-xs font-semibold ${colores.texto}`}>{punto.etiqueta}</span>
                      <div
                        className="mt-1 text-sm text-foreground"
                        dangerouslySetInnerHTML={{ __html: punto.contenido_html ?? '' }}
                      />
                    </div>
                  </div>
                ),
              )}
            </div>
          </div>
        )
      })}

      {!usuario.despacho_id && ajenosPorDespacho.length === 0 && (
        <p className="text-sm italic text-muted-foreground">Sin puntos para esta sesión.</p>
      )}
    </div>
  )
}

function agruparAjenos(puntos: Punto[], miDespachoId: number | null): [number, Punto[]][] {
  const grupos = new Map<number, Punto[]>()
  for (const punto of puntos) {
    if (miDespachoId && punto.despacho_id === miDespachoId) continue
    const grupo = grupos.get(punto.despacho_id)
    if (grupo) {
      grupo.push(punto)
    } else {
      grupos.set(punto.despacho_id, [punto])
    }
  }
  return [...grupos.entries()]
}
