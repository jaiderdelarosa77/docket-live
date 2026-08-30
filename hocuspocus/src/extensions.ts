import { Image } from '@tiptap/extension-image';
import { Table, TableCell, TableHeader, TableRow } from '@tiptap/extension-table';
import { StarterKit } from '@tiptap/starter-kit';
import type { AnyExtension } from '@tiptap/core';

/**
 * Debe coincidir exactamente con frontend/src/lib/collaborative-editor.ts —
 * es el mismo set que definía backend/resources/js/editor-punto.js (negrita,
 * cursiva, imágenes, tablas; el resto de StarterKit desactivado a propósito).
 * TiptapTransformer usa este esquema para convertir HTML <-> Y.Doc; si los
 * dos lados no coinciden, el contenido se corrompe o se pierde al convertir.
 */
export const extensions: AnyExtension[] = [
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
];
