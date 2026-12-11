import { useEffect, useState } from 'react'
import { toast } from 'sonner'
import type { ColumnDef } from '@tanstack/react-table'
import { Plus } from 'lucide-react'
import { apiFetch, mensajeError } from '@/lib/api'
import { useUsuarioActual } from '@/lib/useUsuarioActual'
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
import type { Despacho, Usuario } from '@/lib/api-types'

const inputClase = 'w-full rounded-lg border border-input bg-background px-3 py-2 text-sm'

interface FormularioUsuario {
  nombre: string
  correo: string
  password: string
  rol: Usuario['rol']
  despacho_id: string
  asistente_habilitado: boolean
}

const FORM_VACIO: FormularioUsuario = {
  nombre: '',
  correo: '',
  password: '',
  rol: 'despacho',
  despacho_id: '',
  asistente_habilitado: false,
}

/** Puerto de admin/usuarios/{index,form}.blade.php. */
export function AdminUsuariosPage() {
  const { usuario: yo } = useUsuarioActual()
  const [usuarios, setUsuarios] = useState<Usuario[]>([])
  const [despachos, setDespachos] = useState<Despacho[]>([])
  const [cargando, setCargando] = useState(true)
  const [editando, setEditando] = useState<Usuario | null | 'nuevo'>(null)
  const [form, setForm] = useState<FormularioUsuario>(FORM_VACIO)
  const [guardando, setGuardando] = useState(false)
  const [errores, setErrores] = useState<Record<string, string[]>>({})

  function cargar() {
    setCargando(true)
    Promise.all([
      apiFetch('/api/admin/usuarios').then((r) => r.json()),
      apiFetch('/api/admin/despachos').then((r) => r.json()),
    ])
      .then(([datosUsuarios, datosDespachos]) => {
        setUsuarios(datosUsuarios.usuarios)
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

  function abrirEditar(usuario: Usuario) {
    setForm({
      nombre: usuario.nombre,
      correo: usuario.correo,
      password: '',
      rol: usuario.rol,
      despacho_id: usuario.despacho_id ? String(usuario.despacho_id) : '',
      asistente_habilitado: usuario.asistente_habilitado,
    })
    setErrores({})
    setEditando(usuario)
  }

  async function guardar(evento: React.FormEvent) {
    evento.preventDefault()
    setGuardando(true)
    setErrores({})

    const esNuevo = editando === 'nuevo'
    const ruta = esNuevo ? '/api/admin/usuarios' : `/api/admin/usuarios/${(editando as Usuario).id}`
    const cuerpo: Record<string, unknown> = {
      nombre: form.nombre,
      correo: form.correo,
      rol: form.rol,
      despacho_id: form.rol === 'despacho' ? (form.despacho_id ? Number(form.despacho_id) : null) : null,
    }
    if (form.password) cuerpo.password = form.password
    if (esNuevo) cuerpo.asistente_habilitado = form.asistente_habilitado

    const respuesta = await apiFetch(ruta, {
      method: esNuevo ? 'POST' : 'PUT',
      body: JSON.stringify(cuerpo),
    })

    if (!respuesta.ok) {
      if (respuesta.status === 422) {
        const datos = await respuesta.json()
        setErrores(datos.errors ?? {})
      } else {
        toast.error(await mensajeError(respuesta, 'No se pudo guardar el usuario.'))
      }
      setGuardando(false)
      return
    }

    toast.success(esNuevo ? 'Usuario creado.' : 'Usuario actualizado.')
    setEditando(null)
    setGuardando(false)
    cargar()
  }

  async function alternarActivo(usuario: Usuario) {
    const respuesta = await apiFetch(`/api/admin/usuarios/${usuario.id}/activo`, { method: 'PATCH' })
    if (!respuesta.ok) {
      toast.error(await mensajeError(respuesta, 'No se pudo cambiar el estado.'))
      return
    }
    toast.success(usuario.activo ? 'Usuario desactivado.' : 'Usuario activado.')
    cargar()
  }

  async function alternarAsistente(usuario: Usuario) {
    const respuesta = await apiFetch(`/api/admin/usuarios/${usuario.id}/asistente`, { method: 'PATCH' })
    if (!respuesta.ok) {
      toast.error(await mensajeError(respuesta, 'No se pudo cambiar el asistente.'))
      return
    }
    toast.success(usuario.asistente_habilitado ? 'Asistente IA quitado.' : 'Asistente IA habilitado.')
    cargar()
  }

  const columnas: ColumnDef<Usuario>[] = [
    { accessorKey: 'nombre', header: 'Nombre' },
    { accessorKey: 'correo', header: 'Correo' },
    {
      id: 'rol',
      header: 'Rol',
      cell: ({ row }) => <Badge variant="outline">{row.original.rol === 'admin' ? 'Administrador' : 'Despacho'}</Badge>,
    },
    {
      id: 'despacho',
      header: 'Despacho',
      cell: ({ row }) => row.original.despacho?.nombre ?? '—',
    },
    {
      id: 'estado',
      header: 'Estado',
      cell: ({ row }) => (
        <Badge variant={row.original.activo ? 'default' : 'outline'}>{row.original.activo ? 'Activo' : 'Inactivo'}</Badge>
      ),
    },
    {
      id: 'asistente',
      header: 'Asistente IA',
      cell: ({ row }) => (row.original.asistente_habilitado ? <Badge variant="secondary">Habilitado</Badge> : '—'),
    },
    {
      id: 'acciones',
      header: '',
      cell: ({ row }) => {
        const esUsuarioActual = yo?.id === row.original.id
        return (
          <div className="flex flex-wrap justify-end gap-2">
            <Button variant="outline" size="sm" onClick={() => abrirEditar(row.original)}>
              Editar
            </Button>
            {!esUsuarioActual && (
              <Button variant="outline" size="sm" onClick={() => alternarActivo(row.original)}>
                {row.original.activo ? 'Desactivar' : 'Activar'}
              </Button>
            )}
            <Button variant="outline" size="sm" onClick={() => alternarAsistente(row.original)}>
              {row.original.asistente_habilitado ? 'Quitar IA' : 'Dar IA'}
            </Button>
          </div>
        )
      },
    },
  ]

  return (
    <div className="space-y-4">
      <div className="flex items-center justify-between">
        <h1 className="text-xl font-semibold text-foreground">Usuarios</h1>
        <Button size="sm" onClick={abrirCrear}>
          <Plus className="h-3.5 w-3.5" />
          Nuevo usuario
        </Button>
      </div>

      {cargando ? (
        <p className="text-sm text-muted-foreground">Cargando…</p>
      ) : (
        <DataTable columns={columnas} data={usuarios} emptyMessage="Sin usuarios todavía." />
      )}

      <Dialog open={editando !== null} onOpenChange={(abierto) => !abierto && setEditando(null)}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{editando === 'nuevo' ? 'Nuevo usuario' : 'Editar usuario'}</DialogTitle>
          </DialogHeader>
          <form onSubmit={guardar} className="space-y-3">
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Nombre</label>
              <input value={form.nombre} onChange={(e) => setForm({ ...form, nombre: e.target.value })} className={inputClase} />
              {errores.nombre && <p className="text-xs text-destructive">{errores.nombre[0]}</p>}
            </div>
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Correo</label>
              <input
                type="email"
                value={form.correo}
                onChange={(e) => setForm({ ...form, correo: e.target.value })}
                className={inputClase}
              />
              {errores.correo && <p className="text-xs text-destructive">{errores.correo[0]}</p>}
            </div>
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">
                Contraseña{editando !== 'nuevo' && ' (dejar en blanco para no cambiarla)'}
              </label>
              <input
                type="password"
                value={form.password}
                onChange={(e) => setForm({ ...form, password: e.target.value })}
                className={inputClase}
              />
              {errores.password && <p className="text-xs text-destructive">{errores.password[0]}</p>}
            </div>
            <div className="space-y-1">
              <label className="text-xs font-medium text-muted-foreground">Rol</label>
              <select
                value={form.rol}
                onChange={(e) => setForm({ ...form, rol: e.target.value as Usuario['rol'] })}
                className={inputClase}
              >
                <option value="despacho">Despacho</option>
                <option value="admin">Administrador</option>
              </select>
            </div>
            {form.rol === 'despacho' && (
              <div className="space-y-1">
                <label className="text-xs font-medium text-muted-foreground">Despacho</label>
                <select
                  value={form.despacho_id}
                  onChange={(e) => setForm({ ...form, despacho_id: e.target.value })}
                  className={inputClase}
                >
                  <option value="">— Selecciona —</option>
                  {despachos.map((d) => (
                    <option key={d.id} value={d.id}>
                      {d.codigo} — {d.nombre}
                    </option>
                  ))}
                </select>
                {errores.despacho_id && <p className="text-xs text-destructive">{errores.despacho_id[0]}</p>}
              </div>
            )}
            {editando === 'nuevo' && (
              <label className="flex items-center gap-2 text-sm">
                <input
                  type="checkbox"
                  checked={form.asistente_habilitado}
                  onChange={(e) => setForm({ ...form, asistente_habilitado: e.target.checked })}
                />
                Habilitar asistente IA
              </label>
            )}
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
