import { useEffect, useState } from 'react'
import { useParams } from 'react-router-dom'
import { apiFetch } from '@/lib/api'
import { CollaborativeEditor } from '@/components/CollaborativeEditor'

/**
 * Página de verificación temporal para la Fase 2 (Hocuspocus + Yjs). No es
 * parte de la aplicación real — Fase 4 construye la Vista de sala de verdad
 * y esta página se borra. Solo sirve para confirmar en el navegador que el
 * flujo completo (login -> token de colaboración -> editor sincronizado)
 * funciona de punta a punta.
 */
export function EditorPlayground() {
  const { puntoId } = useParams<{ puntoId: string }>()
  const [autenticado, setAutenticado] = useState<boolean | null>(null)
  const [token, setToken] = useState<string | null>(null)
  const [error, setError] = useState<string | null>(null)

  useEffect(() => {
    apiFetch('/api/me').then((respuesta) => setAutenticado(respuesta.ok))
  }, [])

  useEffect(() => {
    if (!autenticado || !puntoId) return

    apiFetch(`/api/puntos/${puntoId}/token-colaboracion`, { method: 'POST' })
      .then(async (respuesta) => {
        if (!respuesta.ok) {
          const datos = await respuesta.json().catch(() => ({}))
          throw new Error(datos.message ?? `HTTP ${respuesta.status}`)
        }
        return respuesta.json()
      })
      .then((datos) => setToken(datos.token))
      .catch((err) => setError(err.message))
  }, [autenticado, puntoId])

  if (!puntoId) {
    return <p className="p-8 text-destructive">Falta el id del punto en la URL (/dev/editor/:puntoId).</p>
  }

  if (autenticado === null) {
    return <p className="p-8 text-muted-foreground">Cargando…</p>
  }

  if (!autenticado) {
    return <FormularioLogin onExito={() => setAutenticado(true)} />
  }

  if (error) {
    return <p className="p-8 text-destructive">{error}</p>
  }

  if (!token) {
    return <p className="p-8 text-muted-foreground">Pidiendo token de colaboración…</p>
  }

  return (
    <div className="mx-auto max-w-2xl space-y-4 p-8">
      <p className="text-sm text-muted-foreground">Punto #{puntoId} — editor colaborativo (Fase 2)</p>
      <CollaborativeEditor puntoId={Number(puntoId)} token={token} />
    </div>
  )
}

function FormularioLogin({ onExito }: { onExito: () => void }) {
  const [correo, setCorreo] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState<string | null>(null)

  async function enviar(evento: React.FormEvent) {
    evento.preventDefault()
    setError(null)

    const respuesta = await apiFetch('/api/login', {
      method: 'POST',
      body: JSON.stringify({ correo, password }),
    })

    if (!respuesta.ok) {
      const datos = await respuesta.json().catch(() => ({}))
      setError(datos.message ?? 'No se pudo iniciar sesión.')
      return
    }

    onExito()
  }

  return (
    <form onSubmit={enviar} className="mx-auto max-w-sm space-y-3 p-8">
      <p className="text-sm text-muted-foreground">Inicia sesión para probar el editor colaborativo.</p>
      <input
        type="email"
        placeholder="correo"
        value={correo}
        onChange={(e) => setCorreo(e.target.value)}
        className="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
      />
      <input
        type="password"
        placeholder="contraseña"
        value={password}
        onChange={(e) => setPassword(e.target.value)}
        className="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm"
      />
      {error && <p className="text-sm text-destructive">{error}</p>}
      <button type="submit" className="rounded-lg bg-primary px-4 py-2 text-sm text-primary-foreground">
        Entrar
      </button>
    </form>
  )
}
