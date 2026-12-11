import { coloresDespacho } from '@/lib/despacho-colors'
import { Table, TableBody, TableHead, TableHeader, TableRow, TableCell } from '@/components/ui/table'
import type { ConfigTabla, Punto } from '@/lib/api-types'

interface SeccionTablaProps {
  puntos: Punto[]
  config: ConfigTabla
}

/**
 * Puerto de sala/partials/seccion-tabla.blade.php — solo la rama agrupada
 * por despacho (el flag contenedor_compartido ya no lo fija nada en
 * config/secciones_tabla.php, ver backend, así que esa rama quedó muerta).
 */
export function SeccionTabla({ puntos, config }: SeccionTablaProps) {
  const puntosConFilas = puntos.filter((p) => p.filas.length > 0)

  if (puntosConFilas.length === 0) {
    return <p className="text-sm italic text-muted-foreground">Sin puntos para esta sesión.</p>
  }

  const columnas = config.campo_decision ? [...config.columnas, config.campo_decision] : config.columnas

  return (
    <div className="space-y-8">
      {puntosConFilas.map((punto) => {
        const colores = coloresDespacho(punto.despacho?.codigo ?? '')

        return (
          <div key={punto.id} className={`border-l-[3px] ${colores.borde} pl-5`}>
            <h3 className={`mb-3 text-xs font-semibold uppercase tracking-wider ${colores.texto}`}>
              {punto.despacho?.nombre ?? 'Despacho'}
            </h3>
            <div className="overflow-x-auto rounded-xl border border-border bg-background">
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
    </div>
  )
}
