// Tipos a mano que reflejan los API Resources de Laravel (backend/app/Http/Resources).
// No hay cliente autogenerado — mantener en sync manualmente si cambia un Resource.

export interface Despacho {
  id: number
  nombre: string
  codigo: string
  activo: boolean
}

export interface Usuario {
  id: number
  nombre: string
  correo: string
  rol: 'despacho' | 'admin'
  despacho_id: number | null
  activo: boolean
  asistente_habilitado: boolean
  despacho?: Despacho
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
  tipo_contenido: 'texto_enriquecido' | 'tabla_vigilancias' | 'tabla_permisos_estudio'
  orden: number
  despachos?: Despacho[]
  tiene_puntos?: boolean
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

export type ColumnasTabla = Record<'tabla_sierju' | Exclude<Seccion['tipo_contenido'], 'texto_enriquecido'>, ConfigTabla>

export interface Navegacion {
  sesion_anterior: Sesion | null
  sesion_siguiente: Sesion | null
  todas_las_sesiones: Sesion[]
}

export interface ResultadoBusqueda {
  relevancia: number
  sesion: Sesion
  seccion: Seccion
  texto: string
  fragmento: string
}

/** Respuesta de GET /api/buscar?q=. */
export interface RespuestaBusqueda {
  consulta: string
  resultados: ResultadoBusqueda[]
  demasiado_corta: boolean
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

/** Fila aplanada de GET /api/admin/bloqueos — no es un API Resource, la arma el controller a mano. */
export interface BloqueoAdmin {
  punto_id: number
  sesion_fecha: string
  seccion_codigo: string
  despacho_nombre: string
  bloqueado_por_nombre: string | null
  bloqueado_hasta: string
}

/** Fila aplanada de GET /api/admin/auditoria — tampoco es un API Resource. */
export interface AuditoriaPunto {
  punto_id: number
  seccion_codigo: string
  despacho_nombre: string
  numero_orden: number
  creado_por_nombre: string | null
  creado_en: string
  actualizado_por_nombre: string | null
  actualizado_en: string
}
