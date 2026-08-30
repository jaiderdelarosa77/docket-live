import { useEffect, useState } from 'react'
import { EditorContent, useEditor } from '@tiptap/react'
import Collaboration from '@tiptap/extension-collaboration'
import { HocuspocusProvider } from '@hocuspocus/provider'
import { baseExtensions, nombreDocumentoPunto } from '@/lib/collaborative-editor'

interface CollaborativeEditorProps {
  puntoId: number
  token: string
}

const HOCUSPOCUS_URL = import.meta.env.VITE_HOCUSPOCUS_URL ?? 'ws://localhost:1234'

/**
 * Editor colaborativo de texto para un Punto — reemplaza el lock pesimista
 * de bloqueo.js (Fase 2 de MIGRACION.md). Cada usuario dueño del punto que
 * lo abre se conecta al mismo documento Yjs vía Hocuspocus; no hay "guardar"
 * ni conflictos de versión, la sincronización es continua.
 */
export function CollaborativeEditor({ puntoId, token }: CollaborativeEditorProps) {
  const [provider, setProvider] = useState<HocuspocusProvider | null>(null)

  useEffect(() => {
    const instancia = new HocuspocusProvider({
      url: HOCUSPOCUS_URL,
      name: nombreDocumentoPunto(puntoId),
      token,
    })

    setProvider(instancia)

    return () => {
      instancia.destroy()
      setProvider(null)
    }
  }, [puntoId, token])

  if (!provider) {
    return null
  }

  return <Editor provider={provider} />
}

function Editor({ provider }: { provider: HocuspocusProvider }) {
  const editor = useEditor(
    {
      extensions: [
        ...baseExtensions,
        Collaboration.configure({ document: provider.document }),
      ],
      editorProps: {
        attributes: {
          class: 'min-h-[3rem] rounded-lg border border-input bg-background px-3 py-2 text-sm',
        },
      },
    },
    [provider],
  )

  useEffect(() => {
    return () => {
      editor?.destroy()
    }
  }, [editor])

  return <EditorContent editor={editor} />
}
