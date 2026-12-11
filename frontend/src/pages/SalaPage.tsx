import { useEffect, useState } from 'react'
import { useParams } from 'react-router-dom'
import { Download, Lock } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { fechaSalaComoLocal } from '@/lib/fecha'
import { SesionNavegacion } from '@/components/sesion/SesionNavegacion'
import { SeccionTexto } from '@/components/sala/SeccionTexto'
import { SeccionTabla } from '@/components/sala/SeccionTabla'
import { Button } from '@/components/ui/button'
import type { Sesion, VistaSesion } from '@/lib/api-types'

function rutaSala(sesion: Sesion): string {
  return `/sala/${sesion.id}`
}

/** Puerto de sala/mostrar.blade.php — pantalla de solo lectura para proyectar. */
export function SalaPage() {
  const { sesionId } = useParams<{ sesionId?: string }>()
  const [datos, setDatos] = useState<VistaSesion | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [generandoWord, setGenerandoWord] = useState(false)

  useEffect(() => {
    setDatos(null)
    setError(null)

    const ruta = sesionId ? `/api/sala/${sesionId}` : '/api/sala'
    apiFetch(ruta)
      .then(async (respuesta) => {
        if (!respuesta.ok) throw new Error(`HTTP ${respuesta.status}`)
        return (await respuesta.json()) as VistaSesion
      })
      .then(setDatos)
      .catch((err) => setError(err.message))
  }, [sesionId])

  async function generarWord(sesion: Sesion) {
    setGenerandoWord(true)
    try {
      const respuesta = await apiFetch(`/api/sesiones/${sesion.id}/generar-word`, { method: 'POST' })
      if (!respuesta.ok) throw new Error('No se pudo generar el documento Word.')

      const blob = await respuesta.blob()
      const url = URL.createObjectURL(blob)
      const enlace = document.createElement('a')
      enlace.href = url
      enlace.download = `sala-${sesion.fecha_sala}.docx`
      enlace.click()
      URL.revokeObjectURL(url)
    } catch (err) {
      setError(err instanceof Error ? err.message : 'No se pudo generar el documento Word.')
    } finally {
      setGenerandoWord(false)
    }
  }

  if (error) {
    return <p className="p-8 text-destructive">{error}</p>
  }

  if (!datos) {
    return <p className="p-8 text-muted-foreground">Cargando…</p>
  }

  const { sesion, secciones, puntos_por_seccion, columnas_tabla, navegacion } = datos

  return (
    <div className="min-h-svh bg-background">
      <header className="sticky top-0 z-10 bg-[var(--gray-900)] text-[var(--gray-50)] shadow-lg">
        <div className="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3.5">
          <div>
            <p className="text-lg font-semibold leading-tight">Vista de sala</p>
            {sesion && (
              <p className="text-sm leading-tight text-[var(--gray-400)]">
                {fechaSalaComoLocal(sesion.fecha_sala).toLocaleDateString('es-CO', {
                  day: 'numeric',
                  month: 'long',
                  year: 'numeric',
                })}
                {sesion.estado === 'cerrada' && <span className="text-xs"> · cerrada</span>}
              </p>
            )}
          </div>

          {sesion && secciones.length > 0 && (
            <nav className="flex flex-wrap gap-1.5" aria-label="Saltar a sección">
              {secciones.map((seccion) => (
                <a
                  key={seccion.id}
                  href={`#seccion-${seccion.id}`}
                  className="rounded-full bg-white/8 px-3 py-1.5 text-xs font-medium text-[var(--gray-200)] transition-colors hover:bg-white/15"
                >
                  {seccion.codigo}
                </a>
              ))}
            </nav>
          )}

          {sesion && (
            <Button size="sm" disabled={generandoWord} onClick={() => generarWord(sesion)}>
              <Download className="h-3.5 w-3.5" />
              {generandoWord ? 'Generando…' : 'Generar Word'}
            </Button>
          )}
        </div>

        <div className="mx-auto max-w-5xl px-4 pb-3.5">
          <SesionNavegacion sesion={sesion} navegacion={navegacion} rutaSesion={rutaSala} variante="oscuro" />
        </div>
      </header>

      <main className="mx-auto max-w-5xl space-y-14 px-4 py-10">
        {!sesion ? (
          <div className="rounded-xl border border-border p-8 text-center">
            <p className="font-medium text-foreground">No hay ninguna sesión abierta actualmente.</p>
            <p className="mt-2 text-sm text-muted-foreground">Contacta a un administrador para que abra una nueva sesión.</p>
          </div>
        ) : (
          <>
            {sesion.estado === 'cerrada' && (
              <div className="flex items-center gap-2.5 rounded-xl border border-border bg-muted px-4 py-3 text-sm text-muted-foreground">
                <Lock className="h-4 w-4 flex-shrink-0" />
                Estás viendo la sesión del{' '}
                {fechaSalaComoLocal(sesion.fecha_sala).toLocaleDateString('es-CO', {
                  day: 'numeric',
                  month: 'long',
                  year: 'numeric',
                })}{' '}
                — cerrada, solo lectura.
              </div>
            )}

            {secciones.map((seccion) => {
              const puntos = puntos_por_seccion[String(seccion.id)] ?? []

              return (
                <section key={seccion.id} id={`seccion-${seccion.id}`} className="scroll-mt-24">
                  <div className="mb-6 flex items-baseline gap-3 border-b border-border pb-3">
                    <span className="text-sm font-semibold tracking-wide text-primary">{seccion.codigo}</span>
                    <h2 className="text-2xl font-semibold text-foreground">{seccion.titulo}</h2>
                  </div>

                  {seccion.tipo_contenido === 'texto_enriquecido' ? (
                    <SeccionTexto seccion={seccion} puntos={puntos} configSierju={columnas_tabla.tabla_sierju} />
                  ) : (
                    <SeccionTabla puntos={puntos} config={columnas_tabla[seccion.tipo_contenido]} />
                  )}
                </section>
              )
            })}
          </>
        )}
      </main>
    </div>
  )
}
