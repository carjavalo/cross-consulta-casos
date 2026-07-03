<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CasoController extends Controller
{
    // ─── Datos de prueba ──────────────────────────────────────────────────────

    private function casosDemo(): array
    {
        return [
            [
                'ordenumeros'  => 'ORD-2026-001',
                'procnombres'  => 'Gestión de PQRS',
                'area_causante'=> 'Urgencias',
                'ordeestaacs'  => 'Abierto',
                'ordefecregd'  => '2026-05-01T08:00:00',
                'ordefecvend'  => '2026-06-01T08:00:00',
            ],
            [
                'ordenumeros'  => 'ORD-2026-002',
                'procnombres'  => 'Atención al Paciente',
                'area_causante'=> 'Hospitalización',
                'ordeestaacs'  => 'En proceso',
                'ordefecregd'  => '2026-05-10T09:30:00',
                'ordefecvend'  => '2026-05-25T09:30:00',
            ],
            [
                'ordenumeros'  => 'ORD-2026-003',
                'procnombres'  => 'Gestión de PQRS',
                'area_causante'=> 'Consulta Externa',
                'ordeestaacs'  => 'Cerrado',
                'ordefecregd'  => '2026-04-15T14:00:00',
                'ordefecvend'  => '2026-05-15T14:00:00',
            ],
            [
                'ordenumeros'  => 'ORD-2026-004',
                'procnombres'  => 'Auditoría Médica',
                'area_causante'=> 'Cirugía',
                'ordeestaacs'  => 'Abierto',
                'ordefecregd'  => '2026-05-20T11:00:00',
                'ordefecvend'  => '2026-06-20T11:00:00',
            ],
            [
                'ordenumeros'  => 'ORD-2026-005',
                'procnombres'  => 'Atención al Paciente',
                'area_causante'=> 'Pediatría',
                'ordeestaacs'  => 'En proceso',
                'ordefecregd'  => '2026-05-22T07:45:00',
                'ordefecvend'  => '2026-06-05T07:45:00',
            ],
        ];
    }

    private function fichaDemo(string $ordenumeros): array
    {
        $fichas = [
            'ORD-2026-001' => [
                'caso' => [
                    'ordenumeros'    => 'ORD-2026-001',
                    'procnombres'    => 'Gestión de PQRS',
                    'area_causante'  => 'Urgencias',
                    'usuacodigos'    => 'JPEREZ',
                    'ordeestaacs'    => 'Abierto',
                    'ordeestaans'    => null,
                    'ordeobservs'    => 'Paciente refiere demora excesiva en la atención de urgencias el día 01 de mayo.',
                    'ordefecingd'    => '2026-05-01T08:00:00',
                    'ordefecregd'    => '2026-05-01T08:15:00',
                    'ordefecvend'    => '2026-06-01T08:00:00',
                    'ordefecfinad'   => null,
                    'ordefecentn'    => null,
                    'oremnumsegs'    => null,
                    'tiornombres'    => 'Queja',
                    'evennombres'    => 'Oportunidad en la atención',
                    'merenombres'    => 'Presencial',
                    'contidentis'    => '(12345678) María García — Cra 5 # 10-20, Cali',
                    'oremradicas'    => 'RAD-001-2026',
                    'tiorcodigos'    => 'QUE',
                    'evencodigos'    => 'OPO',
                    'causcodigos'    => 'DEM',
                    'priocodigos'    => 'Alta',
                    'infrcodigos'    => null,
                    'infrnombres'    => null,
                    'locanombres'    => 'Cali - Valle del Cauca',
                    'dependencia'    => 'Urgencias Adultos',
                    'paciente_nombre'=> 'Carlos Alberto Ruiz Gómez',
                    'paciindentis'   => '98765432',
                    'pacitelefons'   => '6024567890',
                    'pacinumcels'    => '3001234567',
                    'pacihisclis'    => 'HC-00123456',
                    'sesonombres'    => 'Contributivo',
                    'cousnombres'    => 'Paciente Activo',
                    'ipsenombres'    => 'Nueva EPS',
                    'clienombres'    => null,
                    'grinnombres'    => null,
                    'uesinv'         => null,
                    'tiexnombres'    => null,
                    'valproc'        => null,
                    'diagnostico'    => null,
                ],
                'causnombres' => 'Demora en la atención',
                'anexos' => [
                    ['id' => 1, 'anexnombarch' => 'derecho_peticion.pdf', 'anexrutaarch' => null],
                    ['id' => 2, 'anexnombarch' => 'historia_clinica.pdf', 'anexrutaarch' => null],
                ],
                'actas' => [
                    [
                        'actacodigos'  => 'ACT-001-2026',
                        'tarea'        => ['tarenombres' => 'Investigación interna'],
                        'estadoacta'   => ['esacnombres' => 'En gestión'],
                        'actafechingn' => '2026-05-02T09:00:00',
                        'actafechinin' => '2026-05-02T09:00:00',
                        'actafechvenn' => '2026-05-20T09:00:00',
                        'organizacion' => ['organombres' => 'Jefatura de Urgencias'],
                        'actaactivas'  => 'A',
                        'usuacodigos'  => 'JPEREZ',
                        'transferencias' => [
                            [
                                'id'           => 1,
                                'organizacion' => ['organombres' => 'Calidad y Seguridad del Paciente'],
                                'trtafechan'   => '2026-05-05T10:00:00',
                                'trtafecingn'  => '2026-05-05T09:30:00',
                                'trtaobservas' => 'Se traslada para análisis de causa raíz.',
                            ],
                        ],
                        'actaempresas' => [
                            [
                                'acemnumeros'  => 'ATE-001-2026',
                                'estadoacta'   => ['esacnombres' => 'Atendida'],
                                'acemfeccren'  => '2026-05-03T08:00:00',
                                'acemfecaten'  => '2026-05-03T10:00:00',
                                'acemhorainn'  => 36000,
                                'acemhorafin'  => 39600,
                                'organizacion' => ['organombres' => 'Jefatura de Urgencias'],
                                'acemusuars'   => 'Dr. Luis Martínez',
                                'acemobservas' => 'Se contactó al paciente. Refiere que esperó 4 horas sin ser atendido.',
                                'acemradicas'  => 'RAD-ATE-001',
                                'acemnomexpes' => null,
                                'acemnumexpes' => null,
                                'acemaperturs' => null,
                                'actividades'  => [
                                    ['acticodigos' => 'ACT01', 'actinombres' => 'Llamada telefónica'],
                                    ['acticodigos' => 'ACT02', 'actinombres' => 'Revisión de historia clínica'],
                                ],
                                'archivos' => [
                                    ['archcodigon' => 'ARC001', 'archnombres' => 'respuesta_inicial.pdf', 'archrelacion' => 'ATE-001-2026'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        // Para casos no definidos explícitamente, generar una ficha genérica
        if (!isset($fichas[$ordenumeros])) {
            return [
                'caso' => [
                    'ordenumeros'    => $ordenumeros,
                    'procnombres'    => 'Gestión de PQRS',
                    'area_causante'  => 'Área General',
                    'usuacodigos'    => 'ADMIN',
                    'ordeestaacs'    => 'Abierto',
                    'ordeestaans'    => null,
                    'ordeobservs'    => 'Caso de prueba generado automáticamente.',
                    'ordefecingd'    => now()->toISOString(),
                    'ordefecregd'    => now()->toISOString(),
                    'ordefecvend'    => now()->addMonth()->toISOString(),
                    'ordefecfinad'   => null,
                    'ordefecentn'    => null,
                    'oremnumsegs'    => null,
                    'tiornombres'    => 'Queja',
                    'evennombres'    => 'General',
                    'merenombres'    => 'Presencial',
                    'contidentis'    => null,
                    'oremradicas'    => null,
                    'tiorcodigos'    => 'QUE',
                    'evencodigos'    => 'GEN',
                    'causcodigos'    => null,
                    'priocodigos'    => 'Media',
                    'infrcodigos'    => null,
                    'infrnombres'    => null,
                    'locanombres'    => null,
                    'dependencia'    => null,
                    'paciente_nombre'=> null,
                    'paciindentis'   => null,
                    'pacitelefons'   => null,
                    'pacinumcels'    => null,
                    'pacihisclis'    => null,
                    'sesonombres'    => null,
                    'cousnombres'    => null,
                    'ipsenombres'    => null,
                    'clienombres'    => null,
                    'grinnombres'    => null,
                    'uesinv'         => null,
                    'tiexnombres'    => null,
                    'valproc'        => null,
                    'diagnostico'    => null,
                ],
                'causnombres' => null,
                'anexos'      => [],
                'actas'       => [],
            ];
        }

        return $fichas[$ordenumeros];
    }

    private function fichaExiste(string $ordenumeros): bool
    {
        // TODO: Reemplazar con consulta real → Orden::where('ordenumeros', $ordenumeros)->exists()
        $codigos = array_column($this->casosDemo(), 'ordenumeros');
        return in_array($ordenumeros, $codigos, true);
    }

    // ─── Actions ──────────────────────────────────────────────────────────────

    public function index(Request $request): Response
    {
        return Inertia::render('casos/index', [
            'error' => $request->session()->get('error'),
        ]);
    }

    public function show(string $ordenumeros): Response|RedirectResponse
    {
        if (!$this->fichaExiste($ordenumeros)) {
            return redirect()->route('casos.index')
                ->with('error', "No se encontró ningún caso con el número: {$ordenumeros}");
        }

        $ficha = $this->fichaDemo($ordenumeros);

        return Inertia::render('casos/show', [
            'caso'        => (object) $ficha['caso'],
            'causnombres' => $ficha['causnombres'],
            'anexos'      => $ficha['anexos'],
            'actas'       => $ficha['actas'],
        ]);
    }
}
