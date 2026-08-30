// Tipos a mano que reflejan los API Resources de Laravel (backend/app/Http/Resources).
// No hay cliente autogenerado — mantener en sync manualmente si cambia un Resource.

export interface Despacho {
  id: number
  nombre: string
  codigo: string
  activo: boolean
}

export interface Sesion {
  id: number
  fecha_sala: string
  estado: 'abierta' | 'cerrada'
}

export interface Seccion {
  id: number
  codigo: string
  titulo: string
  tipo_contenido: 'texto_enriquecido' | 'tabla_vigilancias'
  orden: number
  despachos?: Despacho[]
}

export interface PuntoFila {
  id: number
  punto_id: number
  despacho_id: number
  despacho?: Despacho
  orden: number
  datos: Record<string, string>
}

export interface Punto {
  id: number
  seccion_id: number
  tipo_punto: 'texto' | 'tabla_sierju'
  numero_orden: number
  etiqueta: string
  contenido_html: string | null
  despacho_id: number
  despacho?: Despacho
  version: number
  filas: PuntoFila[]
}

export interface ColumnaTabla {
  clave: string
  etiqueta: string
  tipo: 'texto' | 'texto_corto' | 'texto_largo' | 'fecha' | 'seleccion'
  opciones?: string[]
}

export interface ConfigTabla {
  columnas: ColumnaTabla[]
  campo_decision?: ColumnaTabla
}

export type ColumnasTabla = Record<'tabla_sierju' | 'tabla_vigilancias', ConfigTabla>

export interface Navegacion {
  sesion_anterior: Sesion | null
  sesion_siguiente: Sesion | null
  todas_las_sesiones: Sesion[]
}

/** Respuesta de GET /api/sala, /api/sala/{sesion}, /api/sesion-activa, /api/sesiones/{sesion}. */
export interface VistaSesion {
  sesion: Sesion | null
  secciones: Seccion[]
  puntos_por_seccion: Record<string, Punto[]>
  columnas_tabla: ColumnasTabla
  solo_lectura?: boolean
  navegacion: Navegacion
}
