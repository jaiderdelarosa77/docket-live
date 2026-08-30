import { useNavigate } from 'react-router-dom'
import { FormularioLogin } from '@/dev/FormularioLogin'

/**
 * Ruta temporal /dev/login — permite entrar autenticado en el navegador
 * para probar pantallas reales (Vista de sala, etc.) antes de que exista el
 * login real (Fase 4, Paso 4 de MIGRACION.md). Se borra en ese paso.
 */
export function LoginPlayground() {
  const navigate = useNavigate()

  return <FormularioLogin onExito={() => navigate('/sala')} />
}
