import { useEffect, useRef, useState } from 'react'

/**
 * Arrastrar-y-soltar nativo (HTML5 drag/drop, sin librería nueva) para
 * reordenar una lista — puerto del patrón que ya usaban puntos.js/filas.js,
 * adaptado a estado de React en vez de manipular el DOM directamente:
 * mientras se arrastra, se intercambia la posición del ítem arrastrado con
 * el que está debajo del cursor; al soltar, se persiste el orden resultante.
 */
export function useReordenableDragDrop<T>(
  items: T[],
  getId: (item: T) => number,
  onReordenar: (idsEnOrden: number[]) => void,
) {
  const [orden, setOrden] = useState<T[]>(items)
  const arrastrandoRef = useRef<number | null>(null)

  useEffect(() => {
    setOrden(items)
  }, [items])

  function onDragStart(id: number) {
    arrastrandoRef.current = id
  }

  function onDragOverItem(evento: React.DragEvent, overId: number) {
    evento.preventDefault()
    const draggingId = arrastrandoRef.current
    if (draggingId == null || draggingId === overId) return

    setOrden((actual) => {
      const draggingIdx = actual.findIndex((item) => getId(item) === draggingId)
      const overIdx = actual.findIndex((item) => getId(item) === overId)
      if (draggingIdx === -1 || overIdx === -1) return actual

      const copia = [...actual]
      const [item] = copia.splice(draggingIdx, 1)
      copia.splice(overIdx, 0, item)
      return copia
    })
  }

  function onDrop() {
    if (arrastrandoRef.current == null) return
    arrastrandoRef.current = null
    onReordenar(orden.map(getId))
  }

  function onDragEnd() {
    arrastrandoRef.current = null
  }

  return { orden, onDragStart, onDragOverItem, onDrop, onDragEnd }
}
