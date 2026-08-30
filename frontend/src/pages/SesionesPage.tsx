import { useEffect, useState } from 'react'
import { useParams } from 'react-router-dom'
import { Download, Lock } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { fechaSalaComoLocal } from '@/lib/fecha'
import { useUsuarioActual } from '@/lib/useUsuarioActual'
import { SesionNavegacion } from '@/components/sesion/SesionNavegacion'
import { SeccionTextoEditable } from '@/components/sesiones/SeccionTextoEditable'
import { SeccionTablaEditable } from '@/components/sesiones/SeccionTablaEditable'
import { FormularioLogin } from '@/dev/FormularioLogin'
import { Button } from '@/components/ui/button'
import type { Sesion, VistaSesion } from '@/lib/api-types'

function rutaSesion(sesion: Sesion): string {
  return `/sesiones/${sesion.id}`
}

/** Puerto de sesiones/activa.blade.php — pantalla de captura (edición). */
export function SesionesPage() {
  const { sesionId } = useParams<{ sesionId?: string }>()
  const { usuario, cargando: cargandoUsuario } = useUsuarioActual()
  const [datos, setDatos] = useState<VistaSesion | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [generandoWord, setGenerandoWord] = useState(false)

  useEffect(() => {
    if (!usuario) return
    setDatos(null)
    setError(null)

    const ruta = sesionId ? `/api/sesiones/${sesionId}` : '/api/sesion-activa'
    apiFetch(ruta)
      .then(async (respuesta) => {
        if (!respuesta.ok) throw new Error(`HTTP ${respuesta.status}`)
        return (await respuesta.json()) as VistaSesion
      })
      .then(setDatos)
      .catch((err) => setError(err.message))
  }, [sesionId, usuario])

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

  if (cargandoUsuario) {
    return <p className="p-8 text-muted-foreground">Cargando…</p>
  }

  if (!usuario) {
    return <FormularioLogin onExito={() => window.location.reload()} />
  }

  if (error) {
    return <p className="p-8 text-destructive">{error}</p>
  }

  if (!datos) {
    return <p className="p-8 text-muted-foreground">Cargando…</p>
  }

  const { sesion, secciones, puntos_por_seccion, columnas_tabla, navegacion, solo_lectura } = datos

  return (
    <div className="min-h-svh bg-background">
      <div className="mx-auto max-w-5xl space-y-6 px-4 py-8">
        <div className="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-border bg-card px-5 py-4">
          <div>
            <span className="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">Despacho</span>
            <p className="font-medium text-foreground">
              {usuario.rol === 'admin' ? 'Administrador' : (usuario.despacho?.nombre ?? '—')}
            </p>
          </div>
          <div>
            <span className="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">Sesión</span>
            <p className="font-medium text-foreground">
              {sesion ? (
                <>
                  {fechaSalaComoLocal(sesion.fecha_sala).toLocaleDateString('es-CO', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                  })}
                  {sesion.estado === 'cerrada' && <span className="text-xs font-normal text-muted-foreground"> (cerrada)</span>}
                </>
              ) : (
                'Sin sesión activa'
              )}
            </p>
          </div>
          {sesion && (
            <Button size="sm" variant="secondary" disabled={generandoWord} onClick={() => generarWord(sesion)}>
              <Download className="h-3.5 w-3.5" />
              {generandoWord ? 'Generando…' : 'Generar Word de sala'}
            </Button>
          )}
        </div>

        <SesionNavegacion sesion={sesion} navegacion={navegacion} rutaSesion={rutaSesion} variante="claro" />

        {!sesion ? (
          <div className="rounded-xl border border-border bg-muted p-5 text-sm">
            <p className="font-medium text-foreground">No hay ninguna sesión abierta actualmente.</p>
            <p className="mt-1.5 text-muted-foreground">Contacta a un administrador para que abra una nueva sesión.</p>
          </div>
        ) : (
          <>
            {solo_lectura && (
              <div className="flex items-center gap-2.5 rounded-xl border border-border bg-muted px-4 py-3 text-sm text-muted-foreground">
                <Lock className="h-4 w-4 flex-shrink-0" />
                Estás viendo la sesión del{' '}
                {fechaSalaComoLocal(sesion.fecha_sala).toLocaleDateString('es-CO', { day: 'numeric', month: 'long', year: 'numeric' })} —
                cerrada, solo lectura. Nadie puede editarla, ni siquiera el despacho dueño del contenido.
              </div>
            )}

            <div className="space-y-6">
              {secciones.map((seccion) => {
                const puntos = puntos_por_seccion[String(seccion.id)] ?? []
                // En modo solo lectura (sesión cerrada) nadie puede editar, ni
                // siquiera el despacho dueño — se fuerza despacho_id: null para
                // que los componentes de abajo rendericen todo como ajeno.
                const usuarioEfectivo = solo_lectura ? { ...usuario, despacho_id: null } : usuario

                return (
                  <div key={seccion.id} id={`seccion-${seccion.id}`} className="scroll-mt-24 overflow-hidden rounded-xl border border-border bg-card">
                    <div className="flex items-baseline gap-2.5 border-b border-border bg-muted/50 px-5 py-3.5">
                      <span className="text-xs font-semibold tracking-wide text-primary">{seccion.codigo}</span>
                      <h2 className="font-semibold text-foreground">{seccion.titulo}</h2>
                    </div>
                    <div className="p-5">
                      {seccion.tipo_contenido === 'texto_enriquecido' ? (
                        <SeccionTextoEditable
                          seccion={seccion}
                          puntos={puntos}
                          configSierju={columnas_tabla.tabla_sierju}
                          usuario={usuarioEfectivo}
                        />
                      ) : (
                        <SeccionTablaEditable
                          seccionId={seccion.id}
                          puntos={puntos}
                          config={columnas_tabla[seccion.tipo_contenido]}
                          usuario={usuarioEfectivo}
                        />
                      )}
                    </div>
                  </div>
                )
              })}
            </div>
          </>
        )}
      </div>
    </div>
  )
}
