import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import { Table, TableRow, TableCell, TableHeader } from '@tiptap/extension-table';
import { cabeceras } from './http';

async function subirImagen(archivo) {
    const formData = new FormData();
    formData.append('imagen', archivo);

    const respuesta = await fetch('/puntos/imagenes', {
        method: 'POST',
        headers: cabeceras(),
        body: formData,
    });

    if (!respuesta.ok) {
        const datos = await respuesta.json().catch(() => ({}));
        throw new Error(datos.message || 'No se pudo subir la imagen.');
    }

    const datos = await respuesta.json();

    return datos.url;
}

/**
 * Editor TipTap acotado a lo que pide el piloto: negrita, cursiva, imágenes
 * (pegadas o insertadas) y tablas. Se desactivan a propósito el resto de
 * extensiones de StarterKit (encabezados, listas, citas, etc.) para no
 * ofrecer funciones no contempladas en el alcance.
 */
export function crearEditorPunto(elementoMontaje, contenidoInicial, { onUpdate, onFocus, onBlur } = {}) {
    const editor = new Editor({
        element: elementoMontaje,
        editable: true,
        extensions: [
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
            }),
            Image,
            Table.configure({ resizable: false }),
            TableRow,
            TableHeader,
            TableCell,
        ],
        content: contenidoInicial || '<p></p>',
        editorProps: {
            attributes: {
                // El resaltado de "esto se está editando" no usa el :focus nativo del
                // navegador: lo controla puntos.js a mano (clases ring-2/ring-amber-300)
                // para que se mantenga puesto mientras se guarda y se suelta el
                // bloqueo, aunque el foco ya se haya ido del cuadro.
                class: 'contenido-enriquecido min-h-[3rem] px-3 py-2 border border-stone-200 rounded-lg bg-white text-sm transition-shadow',
            },
            handlePaste: (_view, evento) => {
                const archivos = Array.from(evento.clipboardData?.files || [])
                    .filter((archivo) => archivo.type.startsWith('image/'));

                if (archivos.length === 0) {
                    return false;
                }

                evento.preventDefault();

                archivos.forEach(async (archivo) => {
                    try {
                        const url = await subirImagen(archivo);
                        editor.chain().focus().setImage({ src: url }).run();
                    } catch (error) {
                        alert(error.message);
                    }
                });

                return true;
            },
        },
        onUpdate: () => onUpdate?.(),
        onFocus: () => onFocus?.(),
        onBlur: () => onBlur?.(),
    });

    return editor;
}

export async function insertarImagenDesdeArchivo(editor, archivo) {
    const url = await subirImagen(archivo);
    editor.chain().focus().setImage({ src: url }).run();
}

export function insertarTabla(editor) {
    editor.chain().focus().insertTable({ rows: 2, cols: 2, withHeaderRow: true }).run();
}
