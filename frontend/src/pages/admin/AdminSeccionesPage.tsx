import { useEffect, useState } from 'react'
import { toast } from 'sonner'
import type { ColumnDef } from '@tanstack/react-table'
import { Plus, TriangleAlert } from 'lucide-react'
import { apiFetch, mensajeError } from '@/lib/api'
import { useConfirm } from '@/components/ConfirmDialog'
import { DataTable } from '@/components/ui/data-table'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import {
  Dialog,
  DialogContent,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog'
import type { Despacho, Seccion } from '@/lib/api-types'

const inputClase = 'w-full rounded-lg border border-input bg-background px-3 py-2 text-sm'

const TIPOS: { valor: Seccion['tipo_contenido']; etiqueta: string }[] = [
  { valor: 'texto_enriquecido', etiqueta: 'Texto enriquecido' },
  { valor: 'tabla_vigilancias', etiqueta: 'Tabla de vigilancias' },
  { valor: 'tabla_permisos_estudio', etiqueta: 'Tabla de permisos para estudios' },
]

interface FormularioSeccion {
  codigo: string
  titulo: string
  tipo_contenido: Seccion['tipo_contenido']
  orden: string
  despachos: number[]
}

const FORM_VACIO: FormularioSeccion = {
  codigo: '',
  titulo: '',
  tipo_contenido: 'texto_enriquecido',
  orden: '1',
  despachos: [],
}

/** Puerto de admin/secciones/{index,form}.blade.php. */
export function AdminSeccionesPage() {
  const [secciones, setSecciones] = useState<Seccion[]>([])
  const [despachos, setDespachos] = useState<Despacho[]>([])
  const [cargando, setCargando] = useState(true)
  const [editando, setEditando] = useState<Seccion | null | 'nuevo'>(null)
  const [form, setForm] = useState<FormularioSeccion>(FORM_VACIO)
  const [guardando, setGuardando] = useState(false)
  const [errores, setErrores] = useState<Record<string, string[]>>({})
  const confirmar = useConfirm()

  function cargar() {
    setCargando(true)
    Promise.all([
      apiFetch('/api/admin/secciones').then((r) => r.json()),
      apiFetch('/api/admin/despachos').then((r) => r.json()),
    ])
      .then(([datosSecciones, datosDespachos]) => {
        setSecciones(datosSecciones.secciones)
        setDespachos(datosDespachos.despachos)
      })
      .finally(() => setCargando(false))
  }

  useEffect(cargar, [])

  function abrirCrear() {
    setForm(FORM_VACIO)
    setErrores({})
    setEditando('nuevo')
  }

  function abrirEditar(seccion: Seccion) {
    setForm({
      codigo: seccion.codigo,
      titulo: seccion.titulo,
      tipo_contenido: seccion.tipo_contenido,
      orden: String(seccion.orden),
      despachos: (seccion.despachos ?? []).map((d) => d.id),
    })
    setErrores({})
    setEditando(seccion)
  }

  function alternarDespacho(id: number) {
    setForm((actual) => ({
      ...actual,
      despachos: actual.despachos.includes(id) ? actual.despachos.filter((d) => d !== id) : [...actual.despachos, id],
    }))
  }

  async function guardar(evento: React.FormEvent) {
    evento.preventDefault()
    setGuardando(true)
    setErrores({})

    const esNuevo = editando === 'nuevo'
    const ruta = esNuevo ? '/api/admin/secciones' : `/api/admin/secciones/${(editando as Seccion).id}`
    const respuesta = await apiFetch(ruta, {
      method: esNuevo ? 'POST' : 'PUT',
      body: JSON.stringify({
        codigo: form.codigo,
        titulo: form.titulo,
        tipo_contenido: form.tipo_contenido,
        orden: Number(form.orden),
        despachos: form.despachos,
      }),
    })

    if (!respuesta.ok) {
      if (respuesta.status === 422) {
        const datos = await respuesta.json()
        setErrores(datos.errors ?? {})
      } else {
        toast.error(await mensajeError(respuesta, 'No se pudo guardar la sección.'))
      }
      setGuardando(false)
      return
    }

    toast.success(esNuevo ? 'Sección creada.' : 'Sección actualizada.')
    setEditando(null)
    setGuardando(false)
    cargar()
  }

  async function eliminar(seccion: Seccion) {
    const confirmado = await confirmar({
      titulo: 'Eliminar sección',
      mensaje: `¿Eliminar "${seccion.codigo} — ${seccion.titulo}"? Esta acción no se puede deshacer.`,
      textoConfirmar: 'Eliminar',
      peligroso: true,
    })
    if (!confirmado) return

    const respuesta = await apiFetch(`/api/admin/secciones/${seccion.id}`, { method: 'DELETE' })
    if (!respuesta.ok) {
      toast.error(await mensajeError(respuesta, 'No se pudo eliminar la sección.'))
      return
    }
    toast.success('Sección eliminada.')
    cargar()
  }

  const columnas: ColumnDef<Seccion>[] = [
    { accessorKey: 'orden', header: 'Orden' },
    { accessorKey: 'codigo', header: 'Código' },
    { accessorKey: 'titulo', header: 'Título' },
    {
      id: 'tipo',
      header: 'Tipo',
      cell: ({ row }) => (
        <Badge variant="outline">{row.original.tipo_contenido === 'texto_enriquecido' ? 'Texto' : 'Tabla'}</Badge>
      ),
    },
    {
      id: 'despachos',
      header: 'Despachos',
      cell: ({ row }) => (
        <div className="flex flex-wrap gap-1">
          {(row.original.despachos ?? []).map((d) => (
            <Badge key={d.id} variant="secondary">
              {d.codigo}
            </Badge>
          ))}
        </div>
      ),
    },
    {
      id: 'acciones',
      header: '',
      cell: ({ row }) => (
        <div className="flex justify-end gap-2">
          <Button variant="outline" size="sm" onClick={() => abrirEditar(row.original)}>
            Editar
          </Button>
          <Button variant="destructive" size="sm" onClick={() => eliminar(row.original)}>
            Eliminar
          </Button>
        </div>
      ),
    },
  ]

  return (
    <div className="space-y-4">
      <div className="flex items-center justify-between">
        <h1 className="text-xl font-semibold text-foreground">Secciones</h1>
        <Button size="sm" onClick={abrirCrear}>
          <Plus className="h-3.5 w-3.5" />
          Nueva sección
        </Button>
      </div>

      {cargando ? (
        <p className="text-sm text-muted-foreground">Cargando…</p>
      ) : (
        <DataTable columns={columnas} data={secciones} emptyMessage="Sin secciones todavía." />
      )}

      <Dialog open={editando !== null} onOpenChange={(abierto) => !abierto && setEditando(null)}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{editando === 'nuevo' ? 'Nueva sección' : 'Editar sección'}</DialogTitle>
          </DialogHeader>
          <form onSubmit={guardar} className="space-y-3">
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Código</label>
              <input value={form.codigo} onChange={(e) => setForm({ ...form, codigo: e.target.value })} className={inputClase} />
              {errores.codigo && <p className="text-xs text-destructive">{errores.codigo[0]}</p>}
            </div>
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Título</label>
              <input value={form.titulo} onChange={(e) => setForm({ ...form, titulo: e.target.value })} className={inputClase} />
              {errores.titulo && <p className="text-xs text-destructive">{errores.titulo[0]}</p>}
            </div>
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Tipo de contenido</label>
              <select
                value={form.tipo_contenido}
                onChange={(e) => setForm({ ...form, tipo_contenido: e.target.value as Seccion['tipo_contenido'] })}
                className={inputClase}
              >
                {TIPOS.map((t) => (
                  <option key={t.valor} value={t.valor}>
                    {t.etiqueta}
                  </option>
                ))}
              </select>
              {editando !== 'nuevo' && editando?.tiene_puntos && (
                <p className="mt-2 flex items-start gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-2 text-xs text-amber-800">
                  <TriangleAlert className="mt-0.5 h-3.5 w-3.5 flex-shrink-0" />
                  Esta sección ya tiene puntos guardados; cambiar el tipo de contenido puede hacer que dejen de mostrarse
                  correctamente.
                </p>
              )}
            </div>
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Orden</label>
              <input
                type="number"
                min={1}
                value={form.orden}
                onChange={(e) => setForm({ ...form, orden: e.target.value })}
                className={inputClase}
              />
              {errores.orden && <p className="text-xs text-destructive">{errores.orden[0]}</p>}
            </div>
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Despachos con permiso de escribir</label>
              <div className="space-y-1.5 rounded-lg border border-border p-2.5">
                {despachos.map((d) => (
                  <label key={d.id} className="flex items-center gap-2 text-sm">
                    <input
                      type="checkbox"
                      checked={form.despachos.includes(d.id)}
                      onChange={() => alternarDespacho(d.id)}
                    />
                    {d.codigo} — {d.nombre}
                  </label>
                ))}
              </div>
            </div>
            <DialogFooter>
              <Button type="button" variant="outline" onClick={() => setEditando(null)}>
                Cancelar
              </Button>
              <Button type="submit" disabled={guardando}>
                {guardando ? 'Guardando…' : 'Guardar'}
              </Button>
            </DialogFooter>
          </form>
        </DialogContent>
      </Dialog>
    </div>
  )
}
