// Replica Despacho::colorClases()/colorPalabra() del backend
// (backend/app/Models/Despacho.php) — decisión explícita del usuario de
// mantener este esquema de color fijo por código en vez de la escala
// institucional de un solo tono (Fase 3). Tercera reimplementación
// independiente del mismo mapeo (la primera es el backend PHP, la segunda
// backend/scripts/generar_word.py) — mismo patrón ya establecido en el repo.

export interface ColoresDespacho {
  borde: string
  fondo: string
  texto: string
  insignia: string
}

const COLORES_POR_CODIGO: Record<string, ColoresDespacho> = {
  D01: {
    borde: 'border-blue-500',
    fondo: 'bg-blue-50',
    texto: 'text-blue-700',
    insignia: 'bg-blue-100 text-blue-800',
  },
  D02: {
    borde: 'border-green-500',
    fondo: 'bg-green-50',
    texto: 'text-green-700',
    insignia: 'bg-green-100 text-green-800',
  },
  D03: {
    borde: 'border-orange-500',
    fondo: 'bg-orange-50',
    texto: 'text-orange-700',
    insignia: 'bg-orange-100 text-orange-800',
  },
}

const COLOR_DEFECTO: ColoresDespacho = {
  borde: 'border-gray-300',
  fondo: 'bg-gray-50',
  texto: 'text-gray-700',
  insignia: 'bg-gray-100 text-gray-800',
}

export function coloresDespacho(codigo: string): ColoresDespacho {
  return COLORES_POR_CODIGO[codigo] ?? COLOR_DEFECTO
}
