<?php

namespace Database\Seeders;

use App\Models\Despacho;
use App\Models\Punto;
use App\Models\PuntoFila;
use App\Models\Seccion;
use App\Models\Sesion;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba (ficticios, no corresponden a expedientes reales): 3
 * sesiones de sala consecutivas (miércoles 22/07, 29/07 y 05/08 de 2026,
 * ninguna cae en festivo colombiano) con contenido de tipo judicial
 * inventado, para poder ver el punto de sala en pantalla y probar el
 * asistente de IA (RAG) sobre contenido real de la BD.
 */
class PuntoSalaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $despachoIds = Despacho::pluck('id', 'codigo');
        $seccionIds = Seccion::pluck('id', 'codigo');
        $usuarios = Usuario::whereIn('correo', ['d01@example.com', 'd02@example.com', 'd03@example.com'])
            ->with('despacho')
            ->get()
            ->keyBy(fn (Usuario $u) => $u->despacho->codigo);

        // La sesión de arranque (sin contenido, creada antes de que existiera
        // el ciclo semanal) queda cerrada: la reemplaza esta carga de prueba.
        Sesion::where('fecha_sala', '2026-07-18')->update(['estado' => 'cerrada']);

        foreach ($this->sesiones() as $datosSesion) {
            $sesion = Sesion::updateOrCreate(
                ['fecha_sala' => $datosSesion['fecha']],
                ['estado' => $datosSesion['estado']]
            );

            foreach ($datosSesion['despachos'] as $codigoDespacho => $contenido) {
                $despachoId = $despachoIds[$codigoDespacho];
                $usuarioId = $usuarios[$codigoDespacho]->id;

                foreach (['C.1', 'E.1', 'ADIC'] as $codigoSeccion) {
                    if (! isset($contenido[$codigoSeccion])) {
                        continue;
                    }

                    Punto::create([
                        'sesion_id' => $sesion->id,
                        'seccion_id' => $seccionIds[$codigoSeccion],
                        'despacho_id' => $despachoId,
                        'tipo_punto' => 'texto',
                        'numero_orden' => 1,
                        'contenido_html' => '<p>'.$contenido[$codigoSeccion].'</p>',
                        'creado_por' => $usuarioId,
                        'actualizado_por' => $usuarioId,
                    ]);
                }

                if (isset($contenido['F.16'])) {
                    $punto = Punto::create([
                        'sesion_id' => $sesion->id,
                        'seccion_id' => $seccionIds['F.16'],
                        'despacho_id' => $despachoId,
                        'tipo_punto' => 'texto',
                        'numero_orden' => 1,
                        'contenido_html' => null,
                        'creado_por' => $usuarioId,
                        'actualizado_por' => $usuarioId,
                    ]);

                    PuntoFila::create([
                        'punto_id' => $punto->id,
                        'despacho_id' => $despachoId,
                        'orden' => 1,
                        'datos' => $contenido['F.16'],
                    ]);
                }
            }
        }
    }

    private function sesiones(): array
    {
        return [
            [
                'fecha' => '2026-07-22',
                'estado' => 'cerrada',
                'despachos' => [
                    'D01' => [
                        'C.1' => 'Oficio OPT-1102-2026 del Juzgado Primero Civil del Circuito de Cali, remitiendo informe estadístico del segundo trimestre para conocimiento de la Sala.',
                        'E.1' => 'Solicitud de traslado por salud del doctor Jorge Iván Restrepo, Juez Sexto Civil Municipal de Barranquilla, a despacho de igual categoría en Cali. Se anexa concepto médico.',
                        'F.16' => [
                            'radicado' => '76001-31-03-004-2026-00312-00',
                            'fecha_radicado' => '2026-06-15',
                            'oficiosa_de_parte' => 'Oficiosa',
                            'no_proceso' => '2026-00312',
                            'juzgado_vigilado' => 'Juzgado Cuarto Civil del Circuito de Cali',
                            'decision' => 'Se declara cumplida la vigilancia; el despacho evacuó el rezago detectado. Se archiva sin requerimientos.',
                        ],
                    ],
                    'D02' => [
                        'C.1' => 'Comunicación de la Escuela Judicial "Rodrigo Lara Bonilla" invitando a la jornada de inducción a jueces de paz, agosto de 2026.',
                        'E.1' => 'Solicitud de traslado de la doctora Marcela Ponce de León, Jueza Cuarta Administrativa Oral de Villavicencio, por unidad familiar, a Bogotá.',
                        'F.16' => [
                            'radicado' => '11001-33-42-018-2026-00187-00',
                            'fecha_radicado' => '2026-06-20',
                            'oficiosa_de_parte' => 'De parte',
                            'no_proceso' => '2026-00187',
                            'juzgado_vigilado' => 'Juzgado Dieciocho Administrativo Oral de Bogotá',
                            'decision' => 'Se requiere al despacho remitir plan de descongestión dentro de los diez (10) días siguientes.',
                        ],
                    ],
                    'D03' => [
                        'C.1' => 'Oficio 0456-2026 del Juzgado Segundo de Familia de Ibagué solicitando aclaración sobre el reparto de procesos de restitución internacional de menores.',
                        'E.1' => 'Solicitud de traslado del doctor Camilo Andrés Torres, Juez Tercero Penal Municipal de Neiva, invocando riesgo de seguridad certificado por la UNP.',
                        'F.16' => [
                            'radicado' => '73001-40-03-002-2026-00098-00',
                            'fecha_radicado' => '2026-06-22',
                            'oficiosa_de_parte' => 'Oficiosa',
                            'no_proceso' => '2026-00098',
                            'juzgado_vigilado' => 'Juzgado Segundo de Familia de Ibagué',
                            'decision' => 'Se encuentra ajustado a los términos legales; no hay lugar a requerimiento.',
                        ],
                    ],
                ],
            ],
            [
                'fecha' => '2026-07-29',
                'estado' => 'cerrada',
                'despachos' => [
                    'D01' => [
                        'C.1' => 'Oficio 0789-2026 de la Dirección Ejecutiva Seccional de Administración Judicial, remitiendo disponibilidad presupuestal para la creación de cargos de sustanciador.',
                        'E.1' => 'Solicitud de permuta entre el doctor Sergio Andrés Palacios, Juez Primero Promiscuo de Familia de Girardot, y la doctora Lina María Osorio, Jueza Segunda Promiscuo de Familia de Fusagasugá.',
                        'F.16' => [
                            'radicado' => '05001-31-03-011-2026-00276-00',
                            'fecha_radicado' => '2026-07-01',
                            'oficiosa_de_parte' => 'Oficiosa',
                            'no_proceso' => '2026-00276',
                            'juzgado_vigilado' => 'Juzgado Once Civil del Circuito de Medellín',
                            'decision' => 'Se ordena visita de seguimiento en un plazo no mayor a treinta (30) días por persistencia de rezago procesal.',
                        ],
                    ],
                    'D02' => [
                        'C.1' => 'Comunicación del Tribunal Superior del Distrito Judicial informando la designación de conjuez para el proceso 2025-00541.',
                        'E.1' => 'Solicitud de traslado de la doctora Ángela Patricia Rojas, Jueza Segunda Penal del Circuito Especializado de Medellín, por reunificación familiar, a Bogotá.',
                        'F.16' => [
                            'radicado' => '41001-33-33-005-2026-00144-00',
                            'fecha_radicado' => '2026-07-03',
                            'oficiosa_de_parte' => 'De parte',
                            'no_proceso' => '2026-00144',
                            'juzgado_vigilado' => 'Juzgado Quinto Administrativo Oral de Neiva',
                            'decision' => 'Se declara infundada la queja presentada; se archiva la actuación.',
                        ],
                        'ADIC' => 'Informe de gestión del primer semestre de 2026 de la Presidencia, para conocimiento y observaciones de la Sala antes de su remisión al Consejo Superior.',
                    ],
                    'D03' => [
                        'C.1' => 'Oficio 0501-2026 del Juzgado Quinto Laboral del Circuito de Popayán solicitando prórroga para responder requerimiento de la vigilancia F.16 del 22/07/2026.',
                        'E.1' => 'Solicitud de traslado del doctor Édgar Fabián Vargas, Juez Sexto Civil Municipal de Barranquilla, con base en puntaje de carrera judicial vigente.',
                        'F.16' => [
                            'radicado' => '19001-31-89-003-2026-00062-00',
                            'fecha_radicado' => '2026-07-05',
                            'oficiosa_de_parte' => 'Oficiosa',
                            'no_proceso' => '2026-00062',
                            'juzgado_vigilado' => 'Juzgado Tercero de Familia de Popayán',
                            'decision' => 'Se requiere certificación del inventario de procesos represados dentro de los cinco (5) días siguientes.',
                        ],
                    ],
                ],
            ],
            [
                'fecha' => '2026-08-05',
                'estado' => 'abierta',
                'despachos' => [
                    'D01' => [
                        'C.1' => 'Oficio 0912-2026 del Juzgado Cuarto Civil del Circuito de Cali informando el cumplimiento del requerimiento de la sesión del 22/07/2026.',
                        'E.1' => 'Solicitud de traslado de la doctora Natalia Andrea Gómez, Jueza Primera Civil del Circuito de Cali, por resultar mejor ubicada en el nuevo listado de elegibles.',
                        'F.16' => [
                            'radicado' => '76001-31-03-004-2026-00312-00',
                            'fecha_radicado' => '2026-07-20',
                            'oficiosa_de_parte' => 'Oficiosa',
                            'no_proceso' => '2026-00312',
                            'juzgado_vigilado' => 'Juzgado Cuarto Civil del Circuito de Cali',
                            'decision' => 'Verificado el cumplimiento del plan de evacuación; se cierra la vigilancia sin observaciones adicionales.',
                        ],
                        'ADIC' => 'Propuesta de cronograma de visitas de inspección judicial para el segundo semestre de 2026, para aprobación de la Sala.',
                    ],
                    'D02' => [
                        'C.1' => 'Comunicación de la Sala Disciplinaria remitiendo copia de la queja 2026-Q-0234 contra el Juzgado Dieciocho Administrativo Oral de Bogotá, para lo de competencia de esta Sala.',
                        'E.1' => 'Solicitud de traslado del doctor Rodrigo Ernesto Salcedo, Juez Cuarto Administrativo Oral de Villavicencio, por razones de salud de familiar a cargo.',
                        'F.16' => [
                            'radicado' => '50001-33-40-004-2026-00201-00',
                            'fecha_radicado' => '2026-07-18',
                            'oficiosa_de_parte' => 'Oficiosa',
                            'no_proceso' => '2026-00201',
                            'juzgado_vigilado' => 'Juzgado Cuarto Administrativo Oral de Villavicencio',
                            'decision' => 'Se requiere al despacho justificar el término de fijación en lista superior al legal en tres (3) expedientes muestreados.',
                        ],
                    ],
                    'D03' => [
                        'C.1' => 'Oficio 0533-2026 del Juzgado Segundo de Familia de Ibagué anunciando la entrega del despacho por retiro forzoso del titular, a partir del 01/09/2026.',
                        'E.1' => 'Solicitud de traslado de la doctora Paula Ximena Herrera, Jueza Tercera Penal Municipal de Neiva, invocando unidad familiar con cónyuge trasladado a Popayán.',
                        'F.16' => [
                            'radicado' => '08001-40-06-006-2026-00089-00',
                            'fecha_radicado' => '2026-07-22',
                            'oficiosa_de_parte' => 'De parte',
                            'no_proceso' => '2026-00089',
                            'juzgado_vigilado' => 'Juzgado Sexto Civil Municipal de Barranquilla',
                            'decision' => 'Se traslada la queja al despacho para que rinda informe dentro de los cinco (5) días siguientes, previo a decisión de fondo.',
                        ],
                    ],
                ],
            ],
        ];
    }
}
