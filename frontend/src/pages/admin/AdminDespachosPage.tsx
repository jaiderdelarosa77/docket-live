import { useEffect, useState } from 'react'
import { toast } from 'sonner'
import type { ColumnDef } from '@tanstack/react-table'
import { Plus } from 'lucide-react'
import { apiFetch, mensajeError } from '@/lib/api'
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
import type { Despacho } from '@/lib/api-types'

const inputClase = 'w-full rounded-lg border border-input bg-background px-3 py-2 text-sm'

/** Puerto de admin/despachos/{index,form}.blade.php. */
export function AdminDespachosPage() {
  const [despachos, setDespachos] = useState<Despacho[]>([])
  const [cargando, setCargando] = useState(true)
  const [editando, setEditando] = useState<Despacho | null | 'nuevo'>(null)
  const [codigo, setCodigo] = useState('')
  const [nombre, setNombre] = useState('')
  const [guardando, setGuardando] = useState(false)
  const [errores, setErrores] = useState<Record<string, string[]>>({})

  function cargar() {
    setCargando(true)
    apiFetch('/api/admin/despachos')
      .then((r) => r.json())
      .then((datos) => setDespachos(datos.despachos))
      .finally(() => setCargando(false))
  }

  useEffect(cargar, [])

  function abrirCrear() {
    setCodigo('')
    setNombre('')
    setErrores({})
    setEditando('nuevo')
  }

  function abrirEditar(despacho: Despacho) {
    setCodigo(despacho.codigo)
    setNombre(despacho.nombre)
    setErrores({})
    setEditando(despacho)
  }

  async function guardar(evento: React.FormEvent) {
    evento.preventDefault()
    setGuardando(true)
    setErrores({})

    const esNuevo = editando === 'nuevo'
    const ruta = esNuevo ? '/api/admin/despachos' : `/api/admin/despachos/${(editando as Despacho).id}`
    const respuesta = await apiFetch(ruta, {
      method: esNuevo ? 'POST' : 'PUT',
      body: JSON.stringify({ codigo, nombre }),
    })

    if (!respuesta.ok) {
      if (respuesta.status === 422) {
        const datos = await respuesta.json()
        setErrores(datos.errors ?? {})
      } else {
        toast.error(await mensajeError(respuesta, 'No se pudo guardar el despacho.'))
      }
      setGuardando(false)
      return
    }

    toast.success(esNuevo ? 'Despacho creado.' : 'Despacho actualizado.')
    setEditando(null)
    setGuardando(false)
    cargar()
  }

  async function alternarActivo(despacho: Despacho) {
    const respuesta = await apiFetch(`/api/admin/despachos/${despacho.id}/activo`, { method: 'PATCH' })
    if (!respuesta.ok) {
      toast.error(await mensajeError(respuesta, 'No se pudo cambiar el estado.'))
      return
    }
    toast.success(despacho.activo ? 'Despacho desactivado.' : 'Despacho activado.')
    cargar()
  }

  const columnas: ColumnDef<Despacho>[] = [
    { accessorKey: 'codigo', header: 'Código' },
    { accessorKey: 'nombre', header: 'Nombre' },
    {
      id: 'estado',
      header: 'Estado',
      cell: ({ row }) => (
        <Badge variant={row.original.activo ? 'default' : 'outline'}>{row.original.activo ? 'Activo' : 'Inactivo'}</Badge>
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
          <Button variant="outline" size="sm" onClick={() => alternarActivo(row.original)}>
            {row.original.activo ? 'Desactivar' : 'Activar'}
          </Button>
        </div>
      ),
    },
  ]

  return (
    <div className="space-y-4">
      <div className="flex items-center justify-between">
        <h1 className="text-xl font-semibold text-foreground">Despachos</h1>
        <Button size="sm" onClick={abrirCrear}>
          <Plus className="h-3.5 w-3.5" />
          Nuevo despacho
        </Button>
      </div>

      {cargando ? (
        <p className="text-sm text-muted-foreground">Cargando…</p>
      ) : (
        <DataTable columns={columnas} data={despachos} emptyMessage="Sin despachos todavía." />
      )}

      <Dialog open={editando !== null} onOpenChange={(abierto) => !abierto && setEditando(null)}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{editando === 'nuevo' ? 'Nuevo despacho' : 'Editar despacho'}</DialogTitle>
          </DialogHeader>
          <form onSubmit={guardar} className="space-y-3">
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Código</label>
              <input value={codigo} onChange={(e) => setCodigo(e.target.value)} className={inputClase} />
              {errores.codigo && <p className="text-xs text-destructive">{errores.codigo[0]}</p>}
            </div>
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Nombre</label>
              <input value={nombre} onChange={(e) => setNombre(e.target.value)} className={inputClase} />
              {errores.nombre && <p className="text-xs text-destructive">{errores.nombre[0]}</p>}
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
