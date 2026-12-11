import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { Scale } from 'lucide-react'
import { apiFetch } from '@/lib/api'
import { Button } from '@/components/ui/button'

const inputClase = 'w-full rounded-lg border border-input bg-background px-3 py-2 text-sm'

/** Puerto de auth/login.blade.php, con la identidad visual institucional de la Fase 3. */
export function LoginPage() {
  const navigate = useNavigate()
  const [correo, setCorreo] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState<string | null>(null)
  const [enviando, setEnviando] = useState(false)

  async function enviar(evento: React.FormEvent) {
    evento.preventDefault()
    setError(null)
    setEnviando(true)

    let respuesta: Response

    try {
      respuesta = await apiFetch('/api/login', {
        method: 'POST',
        body: JSON.stringify({ correo, password }),
      })
    } catch {
      setError('No se pudo conectar con el servidor. Revisa que la API local esté corriendo.')
      setEnviando(false)
      return
    }

    if (!respuesta.ok) {
      const datos = await respuesta.json().catch(() => ({}))
      setError(datos.errors?.correo?.[0] ?? datos.message ?? 'No se pudo iniciar sesión.')
      setEnviando(false)
      return
    }

    navigate('/', { replace: true })
  }

  return (
    <div className="flex min-h-svh items-center justify-center bg-background px-4">
      <div className="w-full max-w-sm space-y-6">
        <div className="flex flex-col items-center gap-3">
          <span className="flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-primary-foreground">
            <Scale className="h-6 w-6" />
          </span>
          <div className="text-center">
            <h1 className="text-2xl font-semibold text-foreground">Puntos de Sala</h1>
            <p className="mt-0.5 text-sm text-muted-foreground">Ingresa con tu cuenta para continuar</p>
          </div>
        </div>

        <form onSubmit={enviar} className="space-y-4 rounded-xl border border-border bg-card p-6">
          {error && <p className="rounded-lg border border-destructive/30 bg-destructive/10 px-3 py-2 text-sm text-destructive">{error}</p>}

          <div className="space-y-1">
            <label htmlFor="correo" className="block text-sm font-medium text-foreground">
              Correo
            </label>
            <input
              id="correo"
              type="email"
              autoFocus
              required
              value={correo}
              onChange={(e) => setCorreo(e.target.value)}
              className={inputClase}
            />
          </div>

          <div className="space-y-1">
            <label htmlFor="password" className="block text-sm font-medium text-foreground">
              Contraseña
            </label>
            <input
              id="password"
              type="password"
              required
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              className={inputClase}
            />
          </div>

          <Button type="submit" className="w-full" disabled={enviando}>
            {enviando ? 'Ingresando…' : 'Ingresar'}
          </Button>
        </form>
      </div>
    </div>
  )
}
