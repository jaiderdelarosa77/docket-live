import Image from '@tiptap/extension-image'
import { Table, TableCell, TableHeader, TableRow } from '@tiptap/extension-table'
import StarterKit from '@tiptap/starter-kit'
import type { AnyExtension } from '@tiptap/core'

/**
 * Debe coincidir exactamente con hocuspocus/src/extensions.ts — es el mismo
 * set que definía backend/resources/js/editor-punto.js (negrita, cursiva,
 * imágenes, tablas; el resto de StarterKit desactivado a propósito).
 * `undoRedo: false` porque Yjs/Collaboration trae su propio historial de
 * deshacer — el de StarterKit choca con el de la extensión Collaboration.
 */
export const baseExtensions: AnyExtension[] = [
  StarterKit.configure({
    blockquote: false,
    bulletList: false,
    code: false,
    codeBlock: false,
    heading: false,
    horizontalRule: false,
    link: false,
    listItem: false,
    listKeymap: false,
    orderedList: false,
    strike: false,
    underline: false,
    undoRedo: false,
  }),
  Image,
  Table.configure({ resizable: false }),
  TableRow,
  TableHeader,
  TableCell,
]

export function nombreDocumentoPunto(puntoId: number | string): string {
  return `punto.${puntoId}`
}
