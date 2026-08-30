import { coloresDespacho } from '@/lib/despacho-colors'
import { Table, TableBody, TableHead, TableHeader, TableRow, TableCell } from '@/components/ui/table'
import type { ConfigTabla, Punto, Seccion } from '@/lib/api-types'

interface SeccionTextoProps {
  seccion: Seccion
  puntos: Punto[]
  configSierju: ConfigTabla
}

/** Puerto de sala/partials/seccion-texto.blade.php. */
export function SeccionTexto({ seccion, puntos, configSierju }: SeccionTextoProps) {
  const porDespacho = agruparPorDespacho(puntos)

  if (porDespacho.length === 0) {
    return <p className="text-sm italic text-muted-foreground">Sin puntos para esta sesión.</p>
  }

  return (
    <div className="space-y-8">
      {porDespacho.map(([despachoId, puntosDelDespacho]) => {
        const despacho = puntosDelDespacho[0].despacho
        const colores = coloresDespacho(despacho?.codigo ?? '')

        return (
          <div key={despachoId} className={`border-l-[3px] ${colores.borde} pl-5`}>
            <h3 className={`mb-3 text-xs font-semibold uppercase tracking-wider ${colores.texto}`}>
              {despacho?.nombre ?? 'Despacho'}
            </h3>
            <div className="space-y-4">
              {puntosDelDespacho.map((punto) =>
                punto.tipo_punto === 'tabla_sierju' ? (
                  <div key={punto.id}>
                    <span className={`text-sm font-semibold ${colores.texto}`}>
                      {seccion.codigo}.{punto.numero_orden} — SIERJU
                    </span>
                    <div className="mt-2 overflow-x-auto rounded-xl border border-border bg-background">
                      <Table>
                        <TableHeader>
                          <TableRow>
                            {configSierju.columnas.map((columna) => (
                              <TableHead key={columna.clave}>{columna.etiqueta}</TableHead>
                            ))}
                          </TableRow>
                        </TableHeader>
                        <TableBody>
                          {punto.filas.map((fila) => (
                            <TableRow key={fila.id}>
                              {configSierju.columnas.map((columna) => (
                                <TableCell key={columna.clave}>{fila.datos[columna.clave] ?? ''}</TableCell>
                              ))}
                            </TableRow>
                          ))}
                        </TableBody>
                      </Table>
                    </div>
                  </div>
                ) : (
                  <div key={punto.id} className="flex gap-3">
                    <span className={`mt-0.5 flex-shrink-0 text-sm font-semibold ${colores.texto}`}>
                      {seccion.codigo}.{punto.numero_orden}
                    </span>
                    <div
                      className="flex-1 text-base leading-relaxed text-foreground"
                      dangerouslySetInnerHTML={{ __html: punto.contenido_html ?? '' }}
                    />
                  </div>
                ),
              )}
            </div>
          </div>
        )
      })}
    </div>
  )
}

function agruparPorDespacho(puntos: Punto[]): [number, Punto[]][] {
  const grupos = new Map<number, Punto[]>()
  for (const punto of puntos) {
    const grupo = grupos.get(punto.despacho_id)
    if (grupo) {
      grupo.push(punto)
    } else {
      grupos.set(punto.despacho_id, [punto])
    }
  }
  return [...grupos.entries()]
}
