<?php

// Definición de columnas fijas para las secciones de tipo tabla del piloto.
// Cada fila real (PuntoFila.datos) es un JSON con estas claves.
// Verificado contra el documento Word original (no reconstruido de memoria).

return [

    // Ya no corresponde a un tipo_contenido de Seccion: SIERJU es un tipo de
    // Punto (puntos.tipo_punto = 'tabla_sierju') dentro de una sección normal de
    // texto_enriquecido (C.1), con su propio despacho_id como cualquier otro
    // punto. Esta entrada solo define las columnas de esa mini-tabla.
    'tabla_sierju' => [
        'columnas' => [
            ['clave' => 'nombre_despacho', 'etiqueta' => 'Despacho', 'tipo' => 'texto_largo'],
            ['clave' => 'cargo_creado', 'etiqueta' => 'Cargo creado', 'tipo' => 'texto'],
            ['clave' => 'despachos', 'etiqueta' => 'Despachos', 'tipo' => 'texto_corto'],
        ],
    ],

    'tabla_permisos_estudio' => [
        'columnas' => [
            ['clave' => 'codigo', 'etiqueta' => 'CÓD', 'tipo' => 'texto_corto'],
            ['clave' => 'nombres', 'etiqueta' => 'NOMBRES', 'tipo' => 'texto'],
            ['clave' => 'cargo_y_despacho', 'etiqueta' => 'CARGO Y DESPACHO', 'tipo' => 'texto_largo'],
            ['clave' => 'estudio_y_universidad', 'etiqueta' => 'ESTUDIO Y UNIVERSIDAD', 'tipo' => 'texto_largo'],
            ['clave' => 'fechas_solicitadas', 'etiqueta' => 'FECHAS SOLICITADAS', 'tipo' => 'texto'],
            ['clave' => 'horas_habiles', 'etiqueta' => 'HORAS HÁBILES', 'tipo' => 'texto_corto'],
            ['clave' => 'dias_habiles', 'etiqueta' => 'DÍAS HÁBILES', 'tipo' => 'texto_corto'],
            ['clave' => 'turno_habeas_corpus', 'etiqueta' => 'TURNO HABEAS CORPUS (S/N)', 'tipo' => 'seleccion', 'opciones' => ['S', 'N']],
            ['clave' => 'documentos_completos', 'etiqueta' => 'DOCUMENTOS COMPLETOS', 'tipo' => 'texto_corto'],
            ['clave' => 'expresa_compromiso', 'etiqueta' => 'EXPRESA COMPROMISO', 'tipo' => 'texto_corto'],
            ['clave' => 'ponencia', 'etiqueta' => 'PONENCIA (D/F)', 'tipo' => 'seleccion', 'opciones' => ['D', 'F']],
        ],
    ],

    'tabla_vigilancias' => [
        // Un Punto contenedor por despacho (cada despacho ve/edita solo su
        // bloque); quién tiene permiso de escribir aquí lo decide ahora la tabla
        // seccion_despacho, no un flag de esta configuración.
        'columnas' => [
            ['clave' => 'radicado', 'etiqueta' => 'Radicado', 'tipo' => 'texto_corto'],
            ['clave' => 'fecha_radicado', 'etiqueta' => 'Fecha radicado', 'tipo' => 'fecha'],
            ['clave' => 'oficiosa_de_parte', 'etiqueta' => 'Oficiosa / De parte', 'tipo' => 'seleccion', 'opciones' => ['Oficiosa', 'De parte']],
            ['clave' => 'no_proceso', 'etiqueta' => 'No. proceso', 'tipo' => 'texto_corto'],
            ['clave' => 'juzgado_vigilado', 'etiqueta' => 'Juzgado vigilado', 'tipo' => 'texto_largo'],
        ],
        // La decisión se muestra como bloque separado, después de los datos del
        // proceso, tal como en el documento original (incluye numerales largos
        // tipo "PRIMERO:... SEGUNDO:...").
        'campo_decision' => ['clave' => 'decision', 'etiqueta' => 'Decisión', 'tipo' => 'texto_largo'],
        // Pendiente/fuera de alcance del piloto: el documento original trae una
        // imagen adjunta por vigilancia, antes de la tabla de datos. Si se retoma
        // más adelante, agregar aquí una columna opcional 'imagen_url'.
    ],

];
