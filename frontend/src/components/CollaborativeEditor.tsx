import { useEffect, useState } from 'react'
import { EditorContent, useEditor } from '@tiptap/react'
import Collaboration from '@tiptap/extension-collaboration'
import CollaborationCaret from '@tiptap/extension-collaboration-caret'
import { HocuspocusProvider } from '@hocuspocus/provider'
import { History } from 'lucide-react'
import { baseExtensions, nombreDocumentoPunto } from '@/lib/collaborative-editor'
import { apiFetch } from '@/lib/api'
import type { Usuario } from '@/lib/api-types'
import { PuntoRevisionHistory } from '@/components/PuntoRevisionHistory'
import { Separator } from '@/components/ui/separator'
import { ToolbarProvider } from '@/components/toolbars/toolbar-provider'
import { BoldToolbar } from '@/components/toolbars/bold'
import { ItalicToolbar } from '@/components/toolbars/italic'
import { UndoToolbar } from '@/components/toolbars/undo'
import { RedoToolbar } from '@/components/toolbars/redo'
import { ImageToolbar } from '@/components/toolbars/image-toolbar'
import { TableToolbar } from '@/components/toolbars/table-toolbar'

interface CollaborativeEditorProps {
  puntoId: number
  token: string
  usuario: Usuario
}

const HOCUSPOCUS_URL = import.meta.env.VITE_HOCUSPOCUS_URL ?? 'ws://localhost:1234'
const COLORES = ['#b45309', '#047857', '#be185d', '#1d4ed8', '#7c3aed', '#0e7490']

interface Participante {
  id: number
  name: string
  color: string
}

/**
 * Editor colaborativo de texto para un Punto — reemplaza el lock pesimista
 * de bloqueo.js (Fase 2 de MIGRACION.md). Cada usuario dueño del punto que
 * lo abre se conecta al mismo documento Yjs vía Hocuspocus; no hay "guardar"
 * ni conflictos de versión, la sincronización es continua.
 */
export function CollaborativeEditor({ puntoId, token, usuario }: CollaborativeEditorProps) {
  const [provider, setProvider] = useState<HocuspocusProvider | null>(null)
  const [estado, setEstado] = useState<'conectando' | 'sincronizando' | 'listo' | 'desconectado' | 'error'>('conectando')
  const [participantes, setParticipantes] = useState<Participante[]>([])
  const color = COLORES[usuario.id % COLORES.length]

  useEffect(() => {
    let activo = true
    const actualizar = (accion: () => void) => queueMicrotask(() => {
      if (activo) accion()
    })
    let primerToken: string | null = token
    const instancia = new HocuspocusProvider({
      url: HOCUSPOCUS_URL,
      name: nombreDocumentoPunto(puntoId),
      token: async () => {
        if (primerToken) {
          const valor = primerToken
          primerToken = null
          return valor
        }
        const respuesta = await apiFetch(`/api/puntos/${puntoId}/token-colaboracion`, { method: 'POST' })
        if (!respuesta.ok) throw new Error('No se pudo renovar la conexión del editor.')
        return (await respuesta.json()).token as string
      },
      onStatus: ({ status }) => actualizar(() => {
        if (status === 'connected') {
          setEstado((actual) => actual === 'listo' ? 'listo' : 'sincronizando')
        } else {
          setEstado('desconectado')
          setParticipantes([])
        }
      }),
      onSynced: ({ state }) => {
        if (state) actualizar(() => setEstado('listo'))
      },
      onAuthenticationFailed: () => actualizar(() => setEstado('error')),
      onAwarenessUpdate: ({ states }) => {
        const activos = new Map<number, Participante>()
        for (const state of states) {
          const participante = state.user as Participante | undefined
          if (participante?.id && participante.name && participante.color) {
            activos.set(participante.id, participante)
          }
        }
        actualizar(() => setParticipantes([...activos.values()]))
      },
    })

    setProvider(instancia)

    return () => {
      activo = false
      instancia.destroy()
    }
  }, [puntoId, token])

  if (!provider) {
    return null
  }

  return <Editor provider={provider} puntoId={puntoId} usuario={usuario} color={color} estado={estado} participantes={participantes} />
}

function Editor({ provider, puntoId, usuario, color, estado, participantes }: {
  provider: HocuspocusProvider
  puntoId: number
  usuario: Usuario
  color: string
  estado: 'conectando' | 'sincronizando' | 'listo' | 'desconectado' | 'error'
  participantes: Participante[]
}) {
  const [historialAbierto, setHistorialAbierto] = useState(false)
  const editor = useEditor(
    {
      extensions: [
        ...baseExtensions,
        Collaboration.configure({ document: provider.document }),
        CollaborationCaret.configure({ provider, user: { id: usuario.id, name: usuario.nombre, color } }),
      ],
      editable: false,
      editorProps: {
        attributes: {
          class: 'min-h-[3rem] rounded-b-lg border border-t-0 border-input bg-background px-3 py-2 text-sm',
        },
      },
    },
    [provider],
  )

  useEffect(() => {
    editor?.setEditable(estado === 'listo')
  }, [editor, estado])

  useEffect(() => {
    return () => {
      editor?.destroy()
    }
  }, [editor])

  if (!editor) {
    return null
  }

  return (
    <div>
      <ToolbarProvider editor={editor}>
        <div className="flex items-center gap-1 rounded-t-lg border border-input bg-muted/50 px-2 py-1.5">
          <UndoToolbar />
          <RedoToolbar />
          <Separator orientation="vertical" className="h-6" />
          <BoldToolbar />
          <ItalicToolbar />
          <Separator orientation="vertical" className="h-6" />
          <ImageToolbar />
          <TableToolbar />
          <button
            type="button"
            onClick={() => setHistorialAbierto(true)}
            className="ml-auto rounded p-1.5 text-muted-foreground hover:bg-background hover:text-foreground"
            title="Historial de cambios"
            aria-label="Historial de cambios"
          >
            <History className="h-4 w-4" />
          </button>
        </div>
      </ToolbarProvider>
      <EditorContent editor={editor} />
      <div className="flex min-h-8 flex-wrap items-center gap-2 border-x border-b border-input px-3 py-1 text-xs text-muted-foreground">
        <span aria-live="polite">
          {estado === 'listo' ? 'Sincronizado' : estado === 'error' ? 'No se pudo autenticar el editor' : estado === 'desconectado' ? 'Sin conexión' : 'Conectando…'}
        </span>
        {participantes.filter((p) => p.id !== usuario.id).map((p) => (
          <span key={p.id} className="inline-flex items-center gap-1" title={`${p.name} está en este punto`}>
            <span className="h-2 w-2 rounded-full" style={{ backgroundColor: p.color }} />
            {p.name}
          </span>
        ))}
      </div>
      <PuntoRevisionHistory
        puntoId={puntoId}
        editor={editor}
        open={historialAbierto}
        onOpenChange={setHistorialAbierto}
        puedeRestaurar={estado === 'listo'}
      />
    </div>
  )
}
