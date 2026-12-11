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

from copy import deepcopy
from datetime import date
from io import BytesIO
import json
import os
from pathlib import Path
import re
import sys
from xml.etree import ElementTree
from zipfile import ZipFile

from bs4 import BeautifulSoup, NavigableString
from docx import Document
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches
from docx.table import Table
from docx.text.paragraph import Paragraph


PLANTILLA = Path(__file__).with_name('templates') / 'orden-del-dia.docx'
MESES = ('enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
         'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre')
ORDEN_DESPACHOS = ('D02', 'D01', 'D03')  # Presidencia, Consejero, Consejera.
ENCABEZADOS_SIN_CODIGO = {'PUNTOS ADICIONALES': 'ADIC', 'INFORME DE SECRETARÍA': 'SEC'}
GRUPOS = {'B', 'C', 'E', 'F', 'G'}


def resolver_ruta_imagen(src, ruta_storage):
    if not src:
        return None
    prefijo = '/storage/'
    if not src.startswith(prefijo):
        return None
    raiz = Path(ruta_storage).resolve()
    ruta = (raiz / src[len(prefijo):]).resolve()
    return ruta if raiz in ruta.parents else None


def insertar_imagen(parrafo, src, ruta_storage):
    ruta_local = resolver_ruta_imagen(src, ruta_storage)
    if not ruta_local or not os.path.isfile(ruta_local):
        return
    run = parrafo.add_run()
    try:
        run.add_picture(str(ruta_local), width=Inches(4))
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


def crear_parrafo(doc, modelo=None, texto=None):
    parrafo = doc.add_paragraph()
    if modelo is not None and modelo.pPr is not None:
        parrafo._p.insert(0, deepcopy(modelo.pPr))
    if texto is not None:
        parrafo.add_run(texto)
    return parrafo


def poner_etiqueta(parrafo, etiqueta, modelo):
    run = parrafo.add_run(etiqueta + ' ')
    if modelo is not None:
        estilo = modelo.find(qn('w:r'))
        if estilo is not None and estilo.rPr is not None:
            run._r.insert(0, deepcopy(estilo.rPr))
    run.bold = True


def agregar_html_a_documento(doc, html, ruta_storage, etiqueta, modelo):
    soup = BeautifulSoup(html or '', 'html.parser')
    bloques = [n for n in soup.children if getattr(n, 'name', None) or str(n).strip()]
    for indice, nodo in enumerate(bloques or ['']):
        parrafo = None
        if indice == 0 or getattr(nodo, 'name', None) != 'table':
            parrafo = crear_parrafo(doc, modelo)
        if indice == 0:
            poner_etiqueta(parrafo, etiqueta, modelo)

        if getattr(nodo, 'name', None) == 'table':
            agregar_tabla_html(doc, nodo, ruta_storage)
        elif getattr(nodo, 'name', None) == 'img':
            insertar_imagen(parrafo, nodo.get('src'), ruta_storage)
        elif isinstance(nodo, str):
            parrafo.add_run(str(nodo).strip())
        else:
            agregar_inline(parrafo, nodo, ruta_storage)


def agregar_tabla_datos(doc, columnas, filas, modelo=None):
    if modelo is None:
        tabla = doc.add_table(rows=1, cols=len(columnas))
        tabla.style = 'Table Grid'
        for celda, columna in zip(tabla.rows[0].cells, columnas):
            celda.text = columna['etiqueta']
    else:
        tabla = Table(clonar_elemento(modelo), doc._body)
        doc._body._element.insert_element_before(tabla._tbl, 'w:sectPr')
        plantilla_fila = tabla.rows[1]._tr
        for fila in list(tabla.rows)[1:]:
            tabla._tbl.remove(fila._tr)

    for fila in filas:
        if modelo is None:
            fila_docx = tabla.add_row()
        else:
            tabla._tbl.append(clonar_elemento(plantilla_fila))
            fila_docx = tabla.rows[-1]
        for celda, columna in zip(fila_docx.cells, columnas):
            valor = fila['datos'].get(columna['clave'])
            if valor is not None:
                celda.paragraphs[0].add_run(str(valor))


def clonar_elemento(elemento):
    copia = deepcopy(elemento)
    for nodo in copia.iter():
        for atributo in ('w14:paraId', 'w14:textId'):
            nodo.attrib.pop(qn(atributo), None)
    return copia


def copiar_al_final(doc, elemento):
    copia = clonar_elemento(elemento)
    doc._body._element.insert_element_before(copia, 'w:sectPr')
    return copia


def texto_elemento(elemento):
    return ''.join(t.text or '' for t in elemento.iter(qn('w:t')))


def codigo_encabezado(elemento):
    if elemento.tag != qn('w:p'):
        return None
    texto = texto_elemento(elemento).strip()
    coincidencia = re.match(r'^([A-O](?:\.\d+)?)\.\s+[A-ZÁÉÍÓÚ]', texto)
    return coincidencia.group(1) if coincidencia else ENCABEZADOS_SIN_CODIGO.get(texto)


def modelos_de_despacho(elementos):
    inicios = [i for i, elemento in enumerate(elementos)
               if texto_elemento(elemento).startswith('A cargo de')]
    finales = inicios[1:] + [len(elementos)]
    return {codigo: elementos[inicio:fin]
            for codigo, inicio, fin in zip(ORDEN_DESPACHOS, inicios, finales)}


def etiqueta_oficial(codigo, etiqueta):
    if codigo in {'D', 'O'}:
        etiqueta = etiqueta.replace(codigo + '.', codigo + '.1.', 1)
    return etiqueta.rstrip('.') + '.'


def agregar_aportes(doc, seccion, modelos, modelo_general, ruta_storage):
    codigo = seccion['codigo']
    es_texto = seccion['tipo_contenido'] == 'texto_enriquecido'
    aportes = seccion['despachos'] if es_texto else seccion['bloques']
    orden = {codigo: i for i, codigo in enumerate(ORDEN_DESPACHOS)}
    for aporte in sorted(aportes, key=lambda bloque: orden.get(bloque['codigo_despacho'], len(orden))):
        modelo = modelos.get(aporte['codigo_despacho'], [])
        if modelo:
            copiar_al_final(doc, modelo[0])
        else:
            nombre = aporte['nombre' if es_texto else 'despacho']
            parrafo = doc.add_paragraph(style='Heading 3')
            parrafo.add_run(f'A cargo de {nombre}')

        patron = modelo or next(iter(modelos.values()), [])
        correspondencia = next(
            (e for e in patron if texto_elemento(e).startswith('Código de correspondencia:')), None
        )
        if correspondencia is not None:
            copiar_al_final(doc, correspondencia)

        plantilla_punto = next((e for e in patron if texto_elemento(e).startswith(codigo + '.')), modelo_general)
        if es_texto:
            for punto in aporte['puntos']:
                etiqueta = etiqueta_oficial(codigo, punto['etiqueta'])
                if punto['tipo_punto'] == 'tabla_sierju':
                    rotulo = etiqueta if codigo == 'F.12' else f'{etiqueta} SIERJU'
                    poner_etiqueta(crear_parrafo(doc, plantilla_punto), rotulo, plantilla_punto)
                    agregar_tabla_datos(doc, seccion['columnas_sierju'], punto['filas'])
                else:
                    agregar_html_a_documento(doc, punto['contenido_html'], ruta_storage, etiqueta, plantilla_punto)
        else:
            tabla = next((e for e in patron if e.tag == qn('w:tbl')), None)
            if codigo == 'G.4' and plantilla_punto is not modelo_general:
                copiar_al_final(doc, plantilla_punto)
            else:
                poner_etiqueta(crear_parrafo(doc, plantilla_punto), f'{codigo}.1.', plantilla_punto)
            agregar_tabla_datos(doc, seccion['columnas'], aporte['filas'], tabla)
        doc.add_paragraph()


def reemplazar_fecha_encabezado(doc, fecha):
    for parrafo in doc.sections[0].header._element.iter(qn('w:p')):
        nodos = parrafo.xpath('./w:r/w:t')
        texto = ''.join(n.text or '' for n in nodos)
        rango = re.search(r'\d{1,2} de \d{2} de \d{4}', texto)
        if not rango:
            continue
        inicio = 0
        for nodo in nodos:
            valor = nodo.text or ''
            fin = inicio + len(valor)
            if inicio < rango.end() and fin > rango.start():
                antes = valor[:max(rango.start() - inicio, 0)]
                despues = valor[max(rango.end() - inicio, 0):]
                nueva_fecha = fecha.strftime('%d de %m de %Y') if inicio <= rango.start() else ''
                nodo.text = antes + nueva_fecha + despues
            inicio = fin


def compactar_separadores(cuerpo, primer_encabezado):
    anterior_vacio = False
    for elemento in list(cuerpo)[cuerpo.index(primer_encabezado):]:
        vacio = (
            elemento.tag == qn('w:p')
            and not texto_elemento(elemento).strip()
            and not elemento.xpath('.//w:br|.//w:drawing|.//w:pict|.//w:sectPr|.//w:fldChar')
        )
        if vacio and anterior_vacio:
            cuerpo.remove(elemento)
        anterior_vacio = vacio


def guardar_documento(doc, ruta_salida):
    # python-docx también vuelve a serializar partes que no se editaron.
    # Conservamos esas partes del original, incluidas las dos variantes del pie.
    generado = BytesIO()
    doc.save(generado)
    modificados = {'word/document.xml', 'word/header1.xml', 'word/settings.xml'}
    with ZipFile(PLANTILLA) as original, ZipFile(generado) as nuevo, ZipFile(ruta_salida, 'w') as salida:
        incorporados = set(nuevo.namelist()) - set(original.namelist())
        for nombre in ('word/_rels/document.xml.rels', '[Content_Types].xml'):
            originales = {frozenset(e.attrib.items()) for e in ElementTree.fromstring(original.read(nombre))}
            actuales = {frozenset(e.attrib.items()) for e in ElementTree.fromstring(nuevo.read(nombre))}
            if originales != actuales:
                modificados.add(nombre)
        for miembro in original.infolist():
            paquete = nuevo if miembro.filename in modificados else original
            salida.writestr(miembro, paquete.read(miembro.filename))
        for nombre in sorted(incorporados):
            salida.writestr(nuevo.getinfo(nombre), nuevo.read(nombre))


def generar_documento(datos, ruta_salida, ruta_storage):
    doc = Document(PLANTILLA)
    cuerpo = doc._body._element
    elementos = list(cuerpo)
    fecha = date.fromisoformat(datos['sesion']['fecha_sala'])
    for elemento in elementos:
        if re.fullmatch(r'\d{1,2} DE [A-Z]+ DE \d{4}', texto_elemento(elemento)):
            parrafo = Paragraph(elemento, doc._body)
            parrafo.runs[0].text = str(fecha.day)
            parrafo.runs[1].text = f' DE {MESES[fecha.month - 1].upper()} DE {fecha.year}'
            break
    reemplazar_fecha_encabezado(doc, fecha)
    actualizar_campos = doc.settings.element.find(qn('w:updateFields'))
    if actualizar_campos is None:
        actualizar_campos = OxmlElement('w:updateFields')
        doc.settings.element.insert_element_before(actualizar_campos, 'w:hdrShapeDefaults')
    actualizar_campos.set(qn('w:val'), 'true')

    secciones = {seccion['codigo']: seccion for seccion in datos['secciones']}
    encabezados = [(i, codigo) for i, elemento in enumerate(elementos)
                   if (codigo := codigo_encabezado(elemento))]
    firma = next(i for i, elemento in enumerate(elementos)
                 if texto_elemento(elemento) == 'JOSÉ EUDORO NARVÁEZ VITERI')
    modelo_general = next(e for e in elementos if texto_elemento(e).startswith('E.1.1.'))
    limites = encabezados[1:] + [(firma, None)]

    for (inicio, codigo), (fin, _) in zip(encabezados, limites):
        if codigo in GRUPOS:
            continue
        originales = elementos[inicio + 1:fin]
        modelos = modelos_de_despacho(originales)
        ancla = elementos[fin]
        if modelos:
            primer_despacho = next(iter(modelos.values()))[0]
            marcadores = originales[originales.index(primer_despacho):]
            if marcadores[-1].tag == qn('w:p') and not texto_elemento(marcadores[-1]).strip():
                ancla = marcadores.pop()
            for elemento in marcadores:
                cuerpo.remove(elemento)

        seccion = secciones.pop(codigo, None)
        if seccion is not None:
            posicion = len(cuerpo) - 1
            agregar_aportes(doc, seccion, modelos, modelo_general, ruta_storage)
            for elemento in list(cuerpo)[posicion:-1]:
                ancla.addprevious(elemento)

    for seccion in secciones.values():
        posicion = len(cuerpo) - 1
        doc.add_heading(f"{seccion['codigo']}. {seccion['titulo']}", level=2)
        agregar_aportes(doc, seccion, {}, modelo_general, ruta_storage)
        for elemento in list(cuerpo)[posicion:-1]:
            elementos[firma].addprevious(elemento)

    compactar_separadores(cuerpo, elementos[encabezados[0][0]])
    guardar_documento(doc, ruta_salida)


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
