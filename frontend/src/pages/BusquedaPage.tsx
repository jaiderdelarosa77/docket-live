import { useEffect, useState } from 'react'
import { useNavigate, useSearchParams } from 'react-router-dom'
import { Search } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { fechaSalaComoLocal } from '@/lib/fecha'
import { Button } from '@/components/ui/button'
import type { RespuestaBusqueda } from '@/lib/api-types'

/** Puerto de busqueda/index.blade.php. */
export function BusquedaPage() {
  const [params, setParams] = useSearchParams()
  const navigate = useNavigate()
  const consultaUrl = params.get('q') ?? ''
  const [consultaInput, setConsultaInput] = useState(consultaUrl)
  const [datos, setDatos] = useState<RespuestaBusqueda | null>(null)
  const [cargando, setCargando] = useState(false)

  function buscar(consulta: string) {
    setParams(consulta ? { q: consulta } : {})
    if (!consulta) {
      setDatos(null)
      return
    }
    setCargando(true)
    apiFetch(`/api/buscar?q=${encodeURIComponent(consulta)}`)
      .then((respuesta) => respuesta.json())
      .then(setDatos)
      .finally(() => setCargando(false))
  }

  function enviar(evento: React.FormEvent) {
    evento.preventDefault()
    buscar(consultaInput)
  }

  // Busca de una si la URL ya trae ?q= (ej. un enlace compartido).
  useEffect(() => {
    if (consultaUrl) buscar(consultaUrl)
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [])

  return (
    <div className="mx-auto max-w-2xl space-y-6 p-8">
      <h1 className="text-2xl font-semibold text-foreground">Buscar en las sesiones</h1>

      <form onSubmit={enviar} className="flex gap-2">
        <input
          type="search"
          value={consultaInput}
          onChange={(e) => setConsultaInput(e.target.value)}
          placeholder="Buscar en el contenido de todas las sesiones…"
          autoFocus
          className="flex-1 rounded-lg border border-input bg-background px-3 py-2 text-sm"
        />
        <Button type="submit" disabled={cargando}>
          <Search className="h-4 w-4" />
          Buscar
        </Button>
      </form>

      {!datos && !cargando && (
        <p className="text-sm text-muted-foreground">
          Escribe algo para buscar en el texto de los puntos y en las filas de tabla (SIERJU, vigilancias) de todas las sesiones.
        </p>
      )}

      {datos?.demasiado_corta && <p className="text-sm text-muted-foreground">Escribe al menos 3 caracteres para buscar.</p>}

      {datos && !datos.demasiado_corta && datos.resultados.length === 0 && (
        <p className="text-sm text-muted-foreground">Sin resultados para &ldquo;{datos.consulta}&rdquo;.</p>
      )}

      {datos && datos.resultados.length > 0 && (
        <>
          <p className="text-xs text-muted-foreground">
            {datos.resultados.length} resultado(s) para &ldquo;{datos.consulta}&rdquo;
          </p>

          <div className="space-y-3">
            {datos.resultados.map((resultado, indice) => (
              <button
                key={indice}
                type="button"
                onClick={() => navigate(`/sesiones/${resultado.sesion.id}#seccion-${resultado.seccion.id}`)}
                className="block w-full rounded-xl border border-border bg-card p-4 text-left transition-all hover:border-primary/40 hover:shadow-md"
              >
                <div className="mb-1.5 flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
                  <span>
                    {fechaSalaComoLocal(resultado.sesion.fecha_sala).toLocaleDateString('es-CO', {
                      day: 'numeric',
                      month: 'long',
                      year: 'numeric',
                    })}
                  </span>
                  <span>·</span>
                  <span className="font-medium text-foreground">
                    {resultado.seccion.codigo} — {resultado.seccion.titulo}
                  </span>
                  {resultado.sesion.estado === 'cerrada' && <span>(cerrada)</span>}
                </div>
                <p className="text-sm leading-relaxed text-foreground" dangerouslySetInnerHTML={{ __html: resultado.fragmento }} />
              </button>
            ))}
          </div>
        </>
      )}
    </div>
  )
}
