import { useEffect, useState } from 'react'
import type { Editor } from '@tiptap/react'
import { diffWords } from 'diff'
import { RotateCcw } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { useConfirm } from '@/components/ConfirmDialog'
import { Button } from '@/components/ui/button'
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog'

interface Revision {
  id: number
  version: number
  contenido_html: string
  autores: string[]
  creado_en: string
}

interface Props {
  puntoId: number
  editor: Editor
  open: boolean
  onOpenChange: (open: boolean) => void
  puedeRestaurar: boolean
}

function texto(html: string): string {
  return new DOMParser().parseFromString(html, 'text/html').body.textContent ?? ''
}

export function PuntoRevisionHistory({ puntoId, editor, open, onOpenChange, puedeRestaurar }: Props) {
  const [revisiones, setRevisiones] = useState<Revision[]>([])
  const [seleccionada, setSeleccionada] = useState<number | null>(null)
  const [cargando, setCargando] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const confirmar = useConfirm()

  useEffect(() => {
    if (!open) return
    let cancelado = false
    setCargando(true)
    setError(null)

    apiFetch(`/api/puntos/${puntoId}/revisiones`)
      .then(async (respuesta) => {
        if (!respuesta.ok) throw new Error('No se pudo cargar el historial.')
        return (await respuesta.json()) as { revisiones: Revision[] }
      })
      .then((datos) => {
        if (cancelado) return
        setRevisiones(datos.revisiones)
        setSeleccionada(datos.revisiones[0]?.id ?? null)
      })
      .catch((err) => !cancelado && setError(err.message))
      .finally(() => !cancelado && setCargando(false))

    return () => { cancelado = true }
  }, [open, puntoId])

  const indice = revisiones.findIndex((revision) => revision.id === seleccionada)
  const revision = revisiones[indice]
  const anterior = revisiones[indice + 1]
  const cambios = revision && anterior ? diffWords(texto(anterior.contenido_html), texto(revision.contenido_html)) : []

  async function restaurar() {
    if (!revision || !puedeRestaurar) return
    const confirmado = await confirmar({
      titulo: 'Restaurar revisión',
      mensaje: 'El contenido seleccionado reemplazará el texto actual para todas las personas conectadas. Se guardará como una nueva revisión.',
      textoConfirmar: 'Restaurar',
    })
    if (!confirmado) return
    if (!editor.isEditable) {
      setError('El editor está sin conexión. Vuelve a intentarlo cuando se sincronice.')
      return
    }
    editor.commands.setContent(revision.contenido_html)
    onOpenChange(false)
  }

  return (
    <Dialog open={open} onOpenChange={onOpenChange}>
      <DialogContent className="flex max-h-[85vh] flex-col gap-0 overflow-hidden p-0 sm:max-w-4xl">
        <DialogHeader className="border-b border-border px-5 py-4 pr-14">
          <DialogTitle>Historial de cambios</DialogTitle>
          <DialogDescription>Revisiones guardadas de este punto.</DialogDescription>
        </DialogHeader>
        {cargando ? (
          <p className="p-5 text-muted-foreground">Cargando…</p>
        ) : error ? (
          <p className="p-5 text-destructive">{error}</p>
        ) : (
          <div className="grid min-h-0 grid-cols-1 overflow-y-auto sm:grid-cols-[13rem_minmax(0,1fr)] sm:overflow-hidden">
            <div className="max-h-48 overflow-y-auto border-b border-border sm:max-h-none sm:border-b-0 sm:border-r">
              {revisiones.map((item, i) => (
                <button
                  key={item.id}
                  type="button"
                  onClick={() => setSeleccionada(item.id)}
                  className={`block w-full border-b border-border px-4 py-3 text-left text-xs hover:bg-muted ${item.id === seleccionada ? 'bg-muted font-medium' : ''}`}
                >
                  <span className="block text-foreground">{i === 0 ? 'Última guardada · ' : ''}Versión {item.version}</span>
                  <span className="mt-1 block text-muted-foreground">{new Date(item.creado_en).toLocaleString('es-CO')}</span>
                  <span className="mt-1 block text-muted-foreground">{item.autores.join(', ')}</span>
                </button>
              ))}
            </div>
            {revision && (
              <div className="min-h-0 overflow-y-auto p-5">
                <div className="flex flex-wrap items-center justify-between gap-3">
                  <div>
                    <h3 className="font-semibold">Versión {revision.version}</h3>
                    <p className="text-xs text-muted-foreground">{revision.autores.join(', ')}</p>
                  </div>
                  <Button size="sm" variant="outline" disabled={!puedeRestaurar || indice === 0} onClick={restaurar}>
                    <RotateCcw className="h-4 w-4" /> Restaurar
                  </Button>
                </div>
                {anterior && (
                  <section className="mt-6">
                    <h4 className="mb-2 text-xs font-semibold uppercase text-muted-foreground">Cambios frente a la versión anterior</h4>
                    <div className="whitespace-pre-wrap text-sm leading-relaxed">
                      {cambios.map((parte, i) => (
                        <span key={i} className={parte.added ? 'bg-emerald-100 text-emerald-950 dark:bg-emerald-900 dark:text-emerald-100' : parte.removed ? 'bg-rose-100 text-rose-950 line-through dark:bg-rose-900 dark:text-rose-100' : ''}>
                          {parte.value}
                        </span>
                      ))}
                    </div>
                  </section>
                )}
                <section className="mt-6 border-t border-border pt-4">
                  <h4 className="mb-2 text-xs font-semibold uppercase text-muted-foreground">Vista de la revisión</h4>
                  <div className="prose prose-sm max-w-none text-foreground" dangerouslySetInnerHTML={{ __html: revision.contenido_html }} />
                </section>
              </div>
            )}
          </div>
        )}
      </DialogContent>
    </Dialog>
  )
}
