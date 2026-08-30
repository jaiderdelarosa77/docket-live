import { createContext, useCallback, useContext, useRef, useState } from 'react'
import { Button } from '@/components/ui/button'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog'

interface OpcionesConfirmacion {
  titulo: string
  mensaje: string
  textoConfirmar?: string
  peligroso?: boolean
}

type ConfirmFn = (opciones: OpcionesConfirmacion) => Promise<boolean>

const ConfirmContext = createContext<ConfirmFn | null>(null)

/**
 * Reemplaza confirmar.js (modal casero) — un solo Dialog compartido montado
 * en la raíz de la app, expuesto vía useConfirm() como una función imperativa
 * que devuelve una promesa, igual que confirmarAccion() del código viejo.
 */
export function ConfirmProvider({ children }: { children: React.ReactNode }) {
  const [opciones, setOpciones] = useState<OpcionesConfirmacion | null>(null)
  const resolverRef = useRef<((valor: boolean) => void) | null>(null)

  const confirmar = useCallback<ConfirmFn>((nuevasOpciones) => {
    setOpciones(nuevasOpciones)
    return new Promise((resolve) => {
      resolverRef.current = resolve
    })
  }, [])

  function cerrar(valor: boolean) {
    resolverRef.current?.(valor)
    resolverRef.current = null
    setOpciones(null)
  }

  return (
    <ConfirmContext.Provider value={confirmar}>
      {children}
      <Dialog open={opciones !== null} onOpenChange={(abierto) => !abierto && cerrar(false)}>
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{opciones?.titulo}</DialogTitle>
            <DialogDescription>{opciones?.mensaje}</DialogDescription>
          </DialogHeader>
          <DialogFooter>
            <Button variant="outline" onClick={() => cerrar(false)}>
              Cancelar
            </Button>
            <Button variant={opciones?.peligroso ? 'destructive' : 'default'} onClick={() => cerrar(true)}>
              {opciones?.textoConfirmar ?? 'Confirmar'}
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </ConfirmContext.Provider>
  )
}

export function useConfirm(): ConfirmFn {
  const contexto = useContext(ConfirmContext)
  if (!contexto) {
    throw new Error('useConfirm debe usarse dentro de <ConfirmProvider>.')
  }
  return contexto
}
