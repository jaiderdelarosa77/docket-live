#!/usr/bin/env python3
"""
Genera el documento Word final de una sesión de sala a partir de un JSON
producido por Laravel (ver app/Http/Controllers/GeneracionWordController.php).

Uso:
    python3 generar_word.py <entrada.json> <salida.docx> <ruta_storage_public>

<ruta_storage_public> es el directorio storage/app/public de Laravel, para
resolver las imágenes pegadas en los puntos (guardadas como URLs relativas
tipo /storage/puntos-imagenes/archivo.png).
"""

import json
import os
import sys

from bs4 import BeautifulSoup, NavigableString
from docx import Document
from docx.shared import Inches, RGBColor

COLORES_RGB = {
    'azul': RGBColor(0x1D, 0x4E, 0xD8),
    'verde': RGBColor(0x15, 0x80, 0x3D),
    'naranja': RGBColor(0xC2, 0x41, 0x0C),
    'gris': RGBColor(0x37, 0x41, 0x51),
}


def resolver_ruta_imagen(src, ruta_storage):
    if not src:
        return None
    prefijo = '/storage/'
    if src.startswith(prefijo):
        return os.path.join(ruta_storage, src[len(prefijo):])
    return None


def insertar_imagen(parrafo, src, ruta_storage):
    ruta_local = resolver_ruta_imagen(src, ruta_storage)
    if not ruta_local or not os.path.isfile(ruta_local):
        return
    run = parrafo.add_run()
    try:
        run.add_picture(ruta_local, width=Inches(4))
    except Exception:
        # Imagen corrupta o formato no soportado por Word: se omite en vez de
        # tumbar la generación de todo el documento.
        pass


def agregar_inline(parrafo, nodo, ruta_storage, negrita=False, cursiva=False):
    for hijo in nodo.children:
        if isinstance(hijo, NavigableString):
            texto = str(hijo)
            if texto:
                run = parrafo.add_run(texto)
                run.bold = negrita
                run.italic = cursiva
        elif hijo.name in ('strong', 'b'):
            agregar_inline(parrafo, hijo, ruta_storage, negrita=True, cursiva=cursiva)
        elif hijo.name in ('em', 'i'):
            agregar_inline(parrafo, hijo, ruta_storage, negrita=negrita, cursiva=True)
        elif hijo.name == 'br':
            parrafo.add_run().add_break()
        elif hijo.name == 'img':
            insertar_imagen(parrafo, hijo.get('src'), ruta_storage)
        elif hijo.name is not None:
            agregar_inline(parrafo, hijo, ruta_storage, negrita, cursiva)


def agregar_tabla_html(doc, nodo_table, ruta_storage):
    filas_html = nodo_table.find_all('tr')
    if not filas_html:
        return

    num_cols = max(len(fila.find_all(['td', 'th'])) for fila in filas_html)
    if num_cols == 0:
        return

    tabla = doc.add_table(rows=0, cols=num_cols)
    tabla.style = 'Table Grid'

    for fila_html in filas_html:
        fila_docx = tabla.add_row()
        celdas_html = fila_html.find_all(['td', 'th'])
        for indice, celda_html in enumerate(celdas_html):
            if indice >= num_cols:
                break
            parrafo = fila_docx.cells[indice].paragraphs[0]
            agregar_inline(parrafo, celda_html, ruta_storage)


def agregar_html_a_documento(doc, html, ruta_storage, prefijo=None):
    """Convierte el HTML saneado de TipTap (p, br, strong/b, em/i, img, table)
    en párrafos y tablas de Word. `prefijo` (ej. "C.1.1.") se antepone en
    negrita al primer párrafo, como etiqueta del punto."""
    if not html or not html.strip():
        html = '<p></p>'

    soup = BeautifulSoup(html, 'html.parser')
    bloques = [n for n in soup.children if getattr(n, 'name', None) or str(n).strip()]

    if not bloques:
        parrafo = doc.add_paragraph()
        if prefijo:
            parrafo.add_run(prefijo).bold = True
        return

    primero = True
    for nodo in bloques:
        if getattr(nodo, 'name', None) == 'table':
            agregar_tabla_html(doc, nodo, ruta_storage)
            primero = False
            continue

        parrafo = doc.add_paragraph()
        if primero and prefijo:
            parrafo.add_run(prefijo).bold = True

        if getattr(nodo, 'name', None) == 'p':
            agregar_inline(parrafo, nodo, ruta_storage)
        elif getattr(nodo, 'name', None) is None:
            texto = str(nodo).strip()
            if texto:
                parrafo.add_run(texto)

        primero = False


def aplicar_color(run, nombre_color):
    color = COLORES_RGB.get(nombre_color)
    if color:
        run.font.color.rgb = color


def agregar_seccion_texto(doc, seccion):
    if not seccion['despachos']:
        doc.add_paragraph('Sin puntos para esta sesión.')
        return

    # Columnas de la mini-tabla SIERJU, por si algún punto de esta sección es
    # tipo_punto = tabla_sierju (mezclado con puntos de texto normales).
    columnas_sierju = seccion.get('columnas_sierju', [])

    for bloque in seccion['despachos']:
        parrafo_despacho = doc.add_paragraph()
        run = parrafo_despacho.add_run(bloque['nombre'])
        run.bold = True
        aplicar_color(run, bloque['color'])

        for punto in bloque['puntos']:
            if punto.get('tipo_punto') == 'tabla_sierju':
                parrafo = doc.add_paragraph()
                parrafo.add_run(punto['etiqueta'] + '. SIERJU').bold = True
                agregar_tabla_datos(doc, columnas_sierju, punto['filas'])
            else:
                agregar_html_a_documento(doc, punto['contenido_html'], seccion['_ruta_storage'], prefijo=punto['etiqueta'] + '. ')


def agregar_tabla_datos(doc, columnas, filas, incluir_columna_despacho=False):
    total_columnas = len(columnas) + (1 if incluir_columna_despacho else 0)
    tabla = doc.add_table(rows=1, cols=total_columnas)
    tabla.style = 'Table Grid'

    encabezados = tabla.rows[0].cells
    offset = 0
    if incluir_columna_despacho:
        encabezados[0].text = 'Despacho'
        offset = 1
    for indice, columna in enumerate(columnas):
        encabezados[indice + offset].text = columna['etiqueta']

    for fila in filas:
        fila_docx = tabla.add_row()
        offset = 0
        if incluir_columna_despacho:
            fila_docx.cells[0].text = fila.get('despacho', '')
            offset = 1
        for indice, columna in enumerate(columnas):
            valor = fila['datos'].get(columna['clave'], '')
            fila_docx.cells[indice + offset].text = str(valor) if valor is not None else ''


def agregar_seccion_tabla(doc, seccion):
    # Ya solo aplica a tabla_vigilancias (F.16): un bloque de filas por
    # despacho. tabla_sierju ahora se resuelve dentro de agregar_seccion_texto.
    columnas = seccion['columnas']
    bloques = seccion.get('bloques', [])
    if not bloques:
        doc.add_paragraph('Sin puntos para esta sesión.')
        return
    for bloque in bloques:
        parrafo_despacho = doc.add_paragraph()
        run = parrafo_despacho.add_run(bloque['despacho'])
        run.bold = True
        aplicar_color(run, bloque['color'])
        agregar_tabla_datos(doc, columnas, bloque['filas'], incluir_columna_despacho=False)


def generar_documento(datos, ruta_salida, ruta_storage):
    doc = Document()
    doc.add_heading(f"Puntos de Sala — {datos['sesion']['fecha_sala']}", level=0)

    for seccion in datos['secciones']:
        doc.add_heading(f"{seccion['codigo']} — {seccion['titulo']}", level=1)
        seccion['_ruta_storage'] = ruta_storage

        if seccion['tipo_contenido'] == 'texto_enriquecido':
            agregar_seccion_texto(doc, seccion)
        else:
            agregar_seccion_tabla(doc, seccion)

    doc.save(ruta_salida)


def main():
    if len(sys.argv) != 4:
        print('Uso: generar_word.py <entrada.json> <salida.docx> <ruta_storage_public>', file=sys.stderr)
        sys.exit(1)

    ruta_entrada, ruta_salida, ruta_storage = sys.argv[1:4]

    with open(ruta_entrada, 'r', encoding='utf-8') as f:
        datos = json.load(f)

    generar_documento(datos, ruta_salida, ruta_storage)
    print(f'Documento generado: {ruta_salida}')


if __name__ == '__main__':
    main()
