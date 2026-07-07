<?php

namespace App\Http\Controllers;

use App\Support\CrossTunnel;
use DateTime;
use DateTimeZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class CasoController extends Controller
{
    private const CONEXION = 'cross';

    private const TZ = 'America/Bogota';

    // ─── Helpers ────────────────────────────────────────────────────────────────

    /** Convierte un timestamp Unix a "Y/m/d H:i:s" en hora de Colombia, o null. */
    private function fechaHora($ts): ?string
    {
        if (empty($ts) || ! is_numeric($ts)) {
            return null;
        }

        return (new DateTime('@'.(int) $ts))
            ->setTimezone(new DateTimeZone(self::TZ))
            ->format('Y/m/d H:i:s');
    }

    /** Convierte un timestamp Unix a "d/m/Y" (solo fecha) en hora de Colombia, o null. */
    private function fechaCorta($ts): ?string
    {
        if (empty($ts) || ! is_numeric($ts)) {
            return null;
        }

        return (new DateTime('@'.(int) $ts))
            ->setTimezone(new DateTimeZone(self::TZ))
            ->format('d/m/Y');
    }

    /** Convierte segundos desde medianoche a "HH:MM:SS", o null. */
    private function hora($segs): ?string
    {
        if (! is_numeric($segs)) {
            return null;
        }

        $s = (int) $segs;

        return sprintf('%02d:%02d:%02d', intdiv($s, 3600), intdiv($s % 3600, 60), $s % 60);
    }

    /** Une partes de un nombre en un solo string, o null. */
    private function nombre(array $partes): ?string
    {
        $n = trim(implode(' ', array_filter(array_map(fn ($p) => trim((string) $p), $partes))));

        return $n !== '' ? $n : null;
    }

    // ─── Actions ──────────────────────────────────────────────────────────────

    public function index(Request $request): Response
    {
        $error = $request->session()->get('error');
        $recientes = [];

        try {
            CrossTunnel::ensure();

            $recientes = DB::connection(self::CONEXION)->table('orden as o')
                ->leftJoin('proceso as pr', 'pr.proccodigos', '=', 'o.proccodigos')
                ->orderByDesc('o.ordefecregd')
                ->limit(10)
                ->get(['o.ordenumeros', 'o.ordefecregd', 'pr.procnombres'])
                ->map(fn ($r) => [
                    'ordenumeros' => $r->ordenumeros,
                    'procnombres' => $r->procnombres,
                    'fecha' => $this->fechaCorta($r->ordefecregd),
                ])->all();
        } catch (Throwable $e) {
            $error = $error ?? 'No se pudo conectar a la base de datos CROSS. Verifica que el túnel SSH esté activo.';
        }

        return Inertia::render('casos/index', [
            'error' => $error,
            'recientes' => $recientes,
        ]);
    }

    public function show(string $ordenumeros): Response|RedirectResponse
    {
        try {
            CrossTunnel::ensure();

            $ficha = $this->consultarCaso($ordenumeros);
        } catch (Throwable $e) {
            return redirect()->route('casos.index')
                ->with('error', 'No se pudo consultar el caso. Verifica que el túnel SSH a CROSS esté activo.');
        }

        if ($ficha === null) {
            return redirect()->route('casos.index')
                ->with('error', "No se encontró ningún caso con el número: {$ordenumeros}");
        }

        return Inertia::render('casos/show', [
            'caso' => (object) $ficha['caso'],
            'atenciones' => $ficha['atenciones'],
        ]);
    }

    // ─── Consultas a CROSS ──────────────────────────────────────────────────────

    private function consultarCaso(string $ordenumeros): ?array
    {
        $row = DB::connection(self::CONEXION)->table('orden as o')
            ->leftJoin('ordenempresa as oe', 'oe.ordenumeros', '=', 'o.ordenumeros')
            ->leftJoin('organizacion as ac', 'ac.orgacodigos', '=', 'o.ordesitiejes')
            ->leftJoin('tipoorden as ti', 'ti.tiorcodigos', '=', 'oe.tiorcodigos')
            ->leftJoin('evento as ev', function ($j) {
                $j->on('ev.tiorcodigos', '=', 'oe.tiorcodigos')
                    ->on('ev.evencodigos', '=', 'oe.evencodigos');
            })
            ->leftJoin('causa as ca', function ($j) {
                $j->on('ca.tiorcodigos', '=', 'oe.tiorcodigos')
                    ->on('ca.evencodigos', '=', 'oe.evencodigos')
                    ->on('ca.causcodigos', '=', 'oe.causcodigos');
            })
            ->leftJoin('mediorecepcion as me', 'me.merecodigos', '=', 'oe.merecodigos')
            ->leftJoin('localizacion as lo', 'lo.locacodigos', '=', 'oe.locacodigos')
            ->leftJoin('prioridad as pi', 'pi.priocodigos', '=', 'oe.priocodigos')
            ->leftJoin('paciente as pa', 'pa.paciindentis', '=', 'oe.paciindentis')
            ->leftJoin('segurisocial as se', 'se.sesocodigos', '=', 'oe.sesocodigos')
            ->leftJoin('condiusuario as cu', 'cu.couscodigos', '=', 'oe.couscodigos')
            ->leftJoin('ipsservicio as ip', 'ip.ipsecodigos', '=', 'oe.ipsecodigos')
            // Reclamante: contidentis -> solicitante -> contacto -> localizacion
            ->leftJoin('solicitante as so', 'so.solicodigos', '=', 'oe.contidentis')
            ->leftJoin('contacto as co', 'co.contcodigon', '=', 'so.contcodigon')
            ->leftJoin('localizacion as clo', 'clo.locacodigos', '=', 'co.locacodigos')
            ->where('o.ordenumeros', $ordenumeros)
            ->select([
                'o.ordenumeros', 'o.ordeobservs', 'o.ordesitiejes',
                'o.ordefecregd', 'o.ordefecingd', 'o.ordefecvend', 'o.ordefecfinad',
                'ac.organombres as area_causante',
                'ti.tiornombres', 'ev.evennombres', 'ca.causnombres',
                'me.merenombres', 'lo.locanombres', 'pi.prionombres',
                'se.sesonombres', 'cu.cousnombres', 'ip.ipsenombres',
                'oe.paciindentis',
                'pa.paciprinoms', 'pa.pacisegnoms', 'pa.pacipriapes', 'pa.pacisegapes',
                'pa.pacitelefons', 'pa.pacinumcels', 'pa.pacihisclis',
                'co.contindentis',
                'co.contprinoms', 'co.contsegnoms', 'co.contpriapes', 'co.contsegapes',
                'co.contdirecios', 'clo.locanombres as contacto_loc',
            ])
            ->first();

        if ($row === null) {
            return null;
        }

        // Paciente: "(id) NOMBRE"  +  "Tel: x Cel: y"
        $pacienteNombre = $this->nombre([$row->paciprinoms, $row->pacisegnoms, $row->pacipriapes, $row->pacisegapes]);
        $paciente = $row->paciindentis
            ? '('.$row->paciindentis.') '.($pacienteNombre ?? '')
            : $pacienteNombre;
        $pacienteContacto = $row->paciindentis
            ? 'Tel: '.trim((string) $row->pacitelefons).' Cel: '.trim((string) $row->pacinumcels)
            : null;

        // Reclamante: "(id)" / nombre / "direccion localizacion"
        $reclamanteNombre = $this->nombre([$row->contprinoms, $row->contsegnoms, $row->contpriapes, $row->contsegapes]);
        $reclamanteExtra = null;
        if ($row->contindentis) {
            $dir = trim((string) $row->contdirecios) ?: '-';
            $loc = trim((string) $row->contacto_loc) ?: '-';
            $reclamanteExtra = $dir.' '.$loc;
        }

        $caso = [
            'numero' => $row->ordenumeros,
            'fecha_registro' => $this->fechaHora($row->ordefecregd),
            'fecha_digitacion' => $this->fechaHora($row->ordefecingd),
            'fecha_vencimiento' => $this->fechaHora($row->ordefecvend),
            'fecha_finalizacion' => $this->fechaHora($row->ordefecfinad),
            'tipo_caso' => $row->tiornombres,
            'clasificacion' => $row->evennombres,
            'subclasificacion' => $row->causnombres,
            'medio_recepcion' => $row->merenombres,
            'paciente' => $paciente,
            'paciente_contacto' => $pacienteContacto,
            'historia_clinica' => $row->pacihisclis,
            'seguridad_social' => $row->sesonombres,
            'condicion_usuario' => $row->cousnombres,
            'eps' => $row->ipsenombres,
            'reclamante_id' => $row->contindentis ? '('.$row->contindentis.')' : null,
            'reclamante_nombre' => $reclamanteNombre,
            'reclamante_extra' => $reclamanteExtra,
            'localizacion' => $row->locanombres,
            'area_causante' => $row->area_causante ?: $row->ordesitiejes,
            'grupo_interes' => $this->consultarGrupoInteres($ordenumeros),
            'prioridad' => $row->prionombres,
            'observaciones' => $row->ordeobservs,
        ];

        return [
            'caso' => $caso,
            'atenciones' => $this->consultarAtenciones($ordenumeros),
        ];
    }

    /** Grupos de interés del caso, unidos por coma. */
    private function consultarGrupoInteres(string $ordenumeros): ?string
    {
        $grupos = DB::connection(self::CONEXION)->table('ordengruposinteres as og')
            ->leftJoin('gruposinteres as g', 'g.grincodigos', '=', 'og.grincodigos')
            ->where('og.ordenumeros', $ordenumeros)
            ->pluck('g.grinnombres')
            ->filter()
            ->all();

        return $grupos ? implode(', ', $grupos) : null;
    }

    /** Atenciones del caso (todas las actas), con su personal. */
    private function consultarAtenciones(string $ordenumeros): array
    {
        $atenciones = DB::connection(self::CONEXION)->table('actaempresa as ae')
            ->join('acta as a', 'a.actacodigos', '=', 'ae.actacodigos')
            ->leftJoin('estadoacta as es', 'es.esaccodigos', '=', 'ae.esaccodigos')
            ->leftJoin('organizacion as og', 'og.orgacodigos', '=', 'ae.orgacodigos')
            ->where('a.ordenumeros', $ordenumeros)
            ->orderBy('ae.acemfeccren')
            ->get([
                'ae.acemusuars', 'ae.acemfeccren', 'ae.acemfecaten',
                'ae.acemhorainn', 'ae.acemhorafin', 'ae.acemobservas',
                'es.esacnombres', 'og.organombres',
            ]);

        return $atenciones->map(fn ($ae) => [
            'estado' => $ae->esacnombres,
            'registro' => $this->fechaHora($ae->acemfeccren),
            'atencion' => $this->fechaHora($ae->acemfecaten),
            'hora_inicial' => $this->hora($ae->acemhorainn),
            'hora_final' => $this->hora($ae->acemhorafin),
            'dependencia' => $ae->organombres,
            'personal' => $this->consultarPersonal($ae->acemusuars),
            'observaciones' => $ae->acemobservas,
        ])->all();
    }

    /** Personal de una atención vía grupo -> grupodetalle -> personal. */
    private function consultarPersonal($grupcodigon): array
    {
        if (empty($grupcodigon)) {
            return [];
        }

        $personal = DB::connection(self::CONEXION)->table('grupodetalle as gd')
            ->join('personal as p', 'p.perscodigos', '=', 'gd.perscodigos')
            ->where('gd.grupcodigon', $grupcodigon)
            ->get(['p.persidentifs', 'p.persnombres', 'p.persapell1s', 'p.persapell2s', 'gd.persrespons']);

        return $personal->values()->map(function ($p, $i) {
            $nombre = $this->nombre([$p->persnombres, $p->persapell1s, $p->persapell2s]);
            $resp = $p->persrespons === 'S' ? '*' : '';

            return ($i + 1).'. ('.$p->persidentifs.') '.$nombre.$resp;
        })->all();
    }
}
