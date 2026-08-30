import { useState } from 'react'
import { apiFetch } from '@/lib/api'

/**
 * Formulario de login mínimo para probar pantallas autenticadas en el
 * navegador antes de que exista la pantalla de login real (Fase 4, Paso 4
 * de MIGRACION.md). Compartido entre EditorPlayground (Fase 2) y
 * LoginPlayground (Fase 4).
 */
export function FormularioLogin({ onExito }: { onExito: () => void }) {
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
      <p className="text-sm text-muted-foreground">Inicia sesión (formulario temporal de desarrollo).</p>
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
