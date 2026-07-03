import ConsultaLayout from '@/layouts/consulta-layout';
import { Head, Link } from '@inertiajs/react';
import { ChevronLeft, Paperclip, Printer } from 'lucide-react';

// ─── Types ────────────────────────────────────────────────────────────────────

interface Archivo { archcodigon: string; archnombres: string; archrelacion: string }
interface Actividad { acticodigos: string; actinombres: string }

interface Atencion {
    acemnumeros: string;
    esaccodigos: string | null;
    estadoacta?: { esacnombres: string } | null;
    acemfeccren: string | null;
    acemfecaten: string | null;
    acemhorainn: number | null;
    acemhorafin: number | null;
    organizacion?: { organombres: string } | null;
    acemusuars: string | null;
    acemobservas: string | null;
    acemradicas: string | null;
    acemnomexpes: string | null;
    acemnumexpes: string | null;
    acemaperturs: string | null;
    actividades: Actividad[];
    archivos: Archivo[];
}

interface Transferencia {
    id: number;
    organizacion?: { organombres: string } | null;
    trtafechan: string | null;
    trtafecingn: string | null;
    trtaobservas: string | null;
}

interface Acta {
    actacodigos: string;
    tarea?: { tarenombres: string } | null;
    estadoacta?: { esacnombres: string } | null;
    actafechingn: string | null;
    actafechinin: string | null;
    actafechvenn: string | null;
    organizacion?: { organombres: string } | null;
    actaactivas: string;
    usuacodigos: string | null;
    transferencias: Transferencia[];
    actaempresas: Atencion[];
}

interface Caso {
    ordenumeros: string;
    procnombres: string;
    area_causante: string;
    usuacodigos: string | null;
    ordeestaacs: string | null;
    ordeestaans: string | null;
    ordeobservs: string | null;
    ordefecingd: string | null;
    ordefecregd: string | null;
    ordefecvend: string | null;
    ordefecfinad: string | null;
    ordefecentn: string | null;
    oremnumsegs: string | null;
    tiornombres: string;
    evennombres: string;
    merenombres: string;
    contidentis: string | null;
    oremradicas: string | null;
    infrnombres: string | null;
    locanombres: string | null;
    dependencia: string | null;
    paciente_nombre: string | null;
    paciindentis: string | null;
    pacitelefons: string | null;
    pacinumcels: string | null;
    pacihisclis: string | null;
    sesonombres: string | null;
    cousnombres: string | null;
    ipsenombres: string | null;
    priocodigos: string | null;
    clienombres: string | null;
    grinnombres: string | null;
    uesinv: string | null;
    tiexnombres: string | null;
    valproc: string | null;
    diagnostico: string | null;
}

interface Anexo {
    id: number;
    anexnombarch: string;
    anexrutaarch: string | null;
}

interface Props {
    caso: Caso;
    causnombres: string | null;
    anexos: Anexo[];
    actas: Acta[];
}

// ─── Helpers ──────────────────────────────────────────────────────────────────

const fmt = (date: string | null) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('es-CO', {
        year: 'numeric', month: '2-digit', day: '2-digit',
    });
};

const secsToHour = (secs: number | null) => {
    if (secs === null) return '—';
    const h = Math.floor(secs / 3600).toString().padStart(2, '0');
    const m = Math.floor((secs % 3600) / 60).toString().padStart(2, '0');
    return `${h}:${m}`;
};

// ─── Sub-components ───────────────────────────────────────────────────────────

function Section({ title, children }: { title: string; children: React.ReactNode }) {
    return (
        <div className="rounded-lg border border-blue-100 overflow-hidden">
            <div className="bg-[#164ca3] px-4 py-2">
                <h2 className="text-sm font-semibold tracking-wide uppercase text-white">{title}</h2>
            </div>
            <div className="p-4">{children}</div>
        </div>
    );
}

function FieldGrid({ items }: { items: { label: string; value: React.ReactNode }[] }) {
    return (
        <dl className="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2">
            {items.map(({ label, value }) => (
                <div key={label} className="flex flex-col">
                    <dt className="text-[#164ca3] text-xs font-medium">{label}</dt>
                    <dd className="mt-0.5 text-sm">{value || '—'}</dd>
                </div>
            ))}
        </dl>
    );
}

function TransferenciasTable({ transferencias }: { transferencias: Transferencia[] }) {
    if (!transferencias.length) return null;
    return (
        <div className="mt-3">
            <p className="mb-1 text-xs font-semibold uppercase text-blue-700">Transferencias</p>
            <table className="w-full text-xs">
                <thead>
                    <tr className="bg-blue-50 border-b border-blue-100">
                        <th className="px-3 py-1.5 text-left font-medium text-blue-800">Dependencia</th>
                        <th className="px-3 py-1.5 text-left font-medium text-blue-800">F. Registro</th>
                        <th className="px-3 py-1.5 text-left font-medium text-blue-800">F. Ingreso</th>
                        <th className="px-3 py-1.5 text-left font-medium text-blue-800">Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    {transferencias.map((t) => (
                        <tr key={t.id} className="border-b last:border-0 even:bg-blue-50/30">
                            <td className="px-3 py-1.5">{t.organizacion?.organombres ?? '—'}</td>
                            <td className="px-3 py-1.5">{fmt(t.trtafechan)}</td>
                            <td className="px-3 py-1.5">{fmt(t.trtafecingn)}</td>
                            <td className="px-3 py-1.5">{t.trtaobservas ?? '—'}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

function AtencionCard({ atencion }: { atencion: Atencion }) {
    return (
        <div className="rounded-md border p-3">
            <FieldGrid
                items={[
                    { label: 'N° Atención', value: atencion.acemnumeros },
                    { label: 'Estado', value: atencion.estadoacta?.esacnombres },
                    { label: 'Dependencia', value: atencion.organizacion?.organombres },
                    { label: 'Radicación', value: atencion.acemradicas },
                    { label: 'Registro', value: fmt(atencion.acemfeccren) },
                    { label: 'Atención', value: fmt(atencion.acemfecaten) },
                    { label: 'Hora inicial', value: secsToHour(atencion.acemhorainn) },
                    { label: 'Hora final', value: secsToHour(atencion.acemhorafin) },
                    { label: 'Personal', value: atencion.acemusuars },
                    { label: 'Expediente', value: atencion.acemnomexpes },
                    { label: 'N° Expediente', value: atencion.acemnumexpes },
                    { label: 'Apertura', value: atencion.acemaperturs },
                ]}
            />
            {atencion.acemobservas && (
                <div className="mt-2">
                    <span className="text-muted-foreground text-xs font-medium">Observaciones: </span>
                    <span className="text-sm">{atencion.acemobservas}</span>
                </div>
            )}

            {/* Actividades */}
            {atencion.actividades.length > 0 && (
                <div className="mt-3">
                    <p className="mb-1 text-xs font-semibold uppercase text-blue-700">Actividades</p>
                    <table className="w-full text-xs">
                        <thead>
                            <tr className="bg-blue-50 border-b border-blue-100">
                                <th className="px-3 py-1.5 text-left font-medium text-blue-800">Código</th>
                                <th className="px-3 py-1.5 text-left font-medium text-blue-800">Actividad</th>
                            </tr>
                        </thead>
                        <tbody>
                            {atencion.actividades.map((a) => (
                                <tr key={a.acticodigos} className="border-b last:border-0 even:bg-blue-50/30">
                                    <td className="px-3 py-1.5">{a.acticodigos}</td>
                                    <td className="px-3 py-1.5">{a.actinombres}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}

            {/* Archivos de la atención */}
            {atencion.archivos.length > 0 && (
                <div className="mt-3">
                    <p className="mb-1 text-xs font-semibold uppercase text-blue-700">
                        Anexos de la atención
                    </p>
                    <ul className="space-y-1">
                        {atencion.archivos.map((f) => (
                            <li key={f.archcodigon} className="flex items-center gap-1 text-xs">
                                <Paperclip className="text-muted-foreground h-3 w-3 shrink-0" />
                                <a
                                    href={`/archivos/${f.archcodigon}/download`}
                                    className="text-primary hover:underline"
                                >
                                    {f.archnombres}
                                </a>
                            </li>
                        ))}
                    </ul>
                </div>
            )}
        </div>
    );
}

// ─── Page ─────────────────────────────────────────────────────────────────────

export default function CasoShow({ caso, causnombres, anexos, actas }: Props) {

    return (
        <ConsultaLayout title={`Ficha de Caso ${caso.ordenumeros}`}>
            {/* Estilos de impresión */}
            <style>{`
                @media print {
                    /* Ocultar sidebar, header y breadcrumbs del layout */
                    aside, nav, header, [data-sidebar], [data-radix-popper-content-wrapper] { display: none !important; }
                    /* Expandir el área de contenido al full */
                    main, [data-slot="sidebar-inset"] { margin: 0 !important; padding: 0 !important; width: 100% !important; }
                    /* Ocultar botones de acción */
                    .print\\:hidden { display: none !important; }
                    /* Colores legibles en papel */
                    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                    body { font-size: 11pt; }
                    h2 { font-size: 10pt; }
                    .rounded-lg { border-radius: 0 !important; }
                }
            `}</style>

            <div className="flex flex-col gap-6 p-6">
                {/* Header */}
                <div className="print:hidden flex items-center gap-3">
                    <Link href="/casos" className="text-muted-foreground hover:text-foreground">
                        <ChevronLeft className="h-5 w-5" />
                    </Link>
                    <div>
                        <h1 className="text-xl font-bold">Ficha de Caso</h1>
                        <p className="text-muted-foreground text-sm font-mono">{caso.ordenumeros}</p>
                    </div>
                    {caso.oremnumsegs && (
                        <Link
                            href={`/casos/${caso.oremnumsegs}`}
                            className="text-primary ml-auto text-xs hover:underline"
                        >
                            Caso asociado: {caso.oremnumsegs}
                        </Link>
                    )}
                    <button
                        onClick={() => window.print()}
                        className="print:hidden ml-auto inline-flex items-center gap-2 rounded-md border px-4 py-2 text-sm font-medium hover:bg-muted"
                    >
                        <Printer className="h-4 w-4" />
                        Imprimir / PDF
                    </button>
                </div>

                {/* Encabezado visible sólo al imprimir */}
                <div className="hidden print:block mb-4 border-b pb-4">
                    <div className="flex items-center gap-4 mb-3">
                        <img src="/logo_empresa.png" alt="Logo HUV" className="h-16 w-auto" />
                        <div className="flex flex-col leading-snug">
                            <span className="text-sm font-bold text-gray-800">Hospital Universitario del Valle - Evaristo García</span>
                            <span className="text-xs text-gray-500">NIT 890303461-2</span>
                            <span className="text-xs text-gray-500">Calle 5 # 36-08 Cali - Colombia. Tels: 6206000</span>
                        </div>
                    </div>
                    <h1 className="text-base font-bold">Ficha de Caso — {caso.ordenumeros}</h1>
                    <p className="text-xs text-gray-400">Impreso: {new Date().toLocaleDateString('es-CO')}</p>
                </div>

                {/* Información General */}
                <Section title="Información General">
                    <FieldGrid
                        items={[
                            { label: 'Número de Caso', value: caso.ordenumeros },
                            { label: 'Proceso', value: caso.procnombres },
                            { label: 'Área causante', value: caso.area_causante },
                            { label: 'Usuario', value: caso.usuacodigos },
                            { label: 'Estado actual', value: caso.ordeestaacs },
                            { label: 'Estado anterior', value: caso.ordeestaans },
                            { label: 'Fecha de digitación', value: fmt(caso.ordefecingd) },
                            { label: 'Fecha de registro', value: fmt(caso.ordefecregd) },
                            { label: 'Fecha de vencimiento', value: fmt(caso.ordefecvend) },
                            { label: 'Fecha de finalización', value: fmt(caso.ordefecfinad) },
                            { label: 'Fecha de entrega', value: fmt(caso.ordefecentn) },
                            { label: 'Cliente', value: caso.clienombres },
                            { label: 'Grupo de interés', value: caso.grinnombres },
                        ]}
                    />
                    {caso.ordeobservs && (
                        <div className="mt-4 border-t pt-3">
                            <span className="text-muted-foreground text-xs font-medium">Observaciones: </span>
                            <p className="mt-1 text-sm">{caso.ordeobservs}</p>
                        </div>
                    )}
                </Section>

                {/* Información Específica */}
                <Section title="Información Específica">
                    <FieldGrid
                        items={[
                            { label: 'Acudiente / Reclamante', value: caso.contidentis },
                            { label: 'Persona / Entidad denunciada', value: caso.infrnombres },
                            { label: 'Prioridad', value: caso.priocodigos },
                            { label: 'Tipo de Caso', value: caso.tiornombres },
                            { label: 'Clasificación', value: caso.evennombres },
                            { label: 'Subclasificación', value: causnombres },
                            { label: 'Localización', value: caso.locanombres },
                            { label: 'Dependencia', value: caso.dependencia },
                            { label: 'Medio de recepción', value: caso.merenombres },
                            { label: 'Calificación Prospecto', value: caso.oremradicas },
                        ]}
                    />
                </Section>

                {/* Datos del Paciente */}
                {(caso.paciindentis || caso.pacihisclis) && (
                    <Section title="Datos del Paciente">
                        <FieldGrid
                            items={[
                                {
                                    label: 'Paciente',
                                    value: caso.paciindentis
                                        ? `(${caso.paciindentis}) ${caso.paciente_nombre ?? ''}`
                                        : null,
                                },
                                {
                                    label: 'Teléfono / Celular',
                                    value:
                                        caso.pacitelefons || caso.pacinumcels
                                            ? `${caso.pacitelefons ?? ''} / ${caso.pacinumcels ?? ''}`
                                            : null,
                                },
                                { label: 'Número de Historia Clínica', value: caso.pacihisclis },
                                { label: 'Seguridad Social', value: caso.sesonombres },
                                { label: 'Condición del Usuario', value: caso.cousnombres },
                                { label: 'Emp. Aseguradora de Salud (EPS)', value: caso.ipsenombres },
                                { label: 'U.E.S. Involucrada', value: caso.uesinv },
                                { label: 'Tipo de examen', value: caso.tiexnombres },
                                { label: 'Valor de procedimiento', value: caso.valproc },
                                { label: 'Diagnóstico', value: caso.diagnostico },
                            ]}
                        />
                    </Section>
                )}

                {/* Anexos */}
                {anexos.length > 0 && (
                    <Section title="Anexos">
                        <ul className="space-y-1">
                            {anexos.map((a) => (
                                <li key={a.id} className="flex items-center gap-2 text-sm">
                                    <Paperclip className="text-muted-foreground h-4 w-4 shrink-0" />
                                    {a.anexrutaarch ? (
                                        <a
                                            href={a.anexrutaarch}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="text-primary hover:underline"
                                        >
                                            {a.anexnombarch}
                                        </a>
                                    ) : (
                                        <span>{a.anexnombarch}</span>
                                    )}
                                </li>
                            ))}
                        </ul>
                    </Section>
                )}

                {/* Tareas */}
                {actas.length > 0 && (
                    <Section title="Tareas">
                        <div className="space-y-6">
                            {actas.map((acta) => (
                                <div key={acta.actacodigos} className="rounded-lg border border-blue-100 overflow-hidden">
                                    {/* Header strip de tarea */}
                                    <div className="bg-blue-50 border-b border-blue-100 px-4 py-2 flex items-center gap-2">
                                        <span className="text-xs font-semibold text-blue-700 uppercase">
                                            {acta.tarea?.tarenombres ?? 'Tarea'}
                                        </span>
                                        <span className="ml-auto text-xs text-blue-400 font-mono">{acta.actacodigos}</span>
                                    </div>
                                    <div className="p-4">
                                    {/* Encabezado tarea */}
                                    <FieldGrid
                                        items={[
                                            { label: 'Tarea', value: acta.tarea?.tarenombres },
                                            { label: 'Estado', value: acta.estadoacta?.esacnombres },
                                            { label: 'Dependencia', value: acta.organizacion?.organombres },
                                            { label: 'Usuario', value: acta.usuacodigos },
                                            { label: 'Fecha de ingreso', value: fmt(acta.actafechingn) },
                                            { label: 'Fecha de inicio', value: fmt(acta.actafechinin) },
                                            { label: 'Fecha de vencimiento', value: fmt(acta.actafechvenn) },
                                        ]}
                                    />

                                    {/* Transferencias */}
                                    <TransferenciasTable transferencias={acta.transferencias} />

                                    {/* Atenciones */}
                                    {acta.actaempresas.length > 0 && (
                                        <div className="mt-4">
                                            <p className="mb-2 text-xs font-semibold uppercase text-blue-700">
                                                Atenciones
                                            </p>
                                            <div className="space-y-3">
                                                {acta.actaempresas.map((at) => (
                                                    <AtencionCard key={at.acemnumeros} atencion={at} />
                                                ))}
                                            </div>
                                        </div>
                                    )}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </Section>
                )}

                {/* Botón inferior imprimir */}
                <div className="print:hidden flex justify-end">
                    <button
                        onClick={() => window.print()}
                        className="inline-flex items-center gap-2 rounded-md border px-4 py-2 text-sm font-medium hover:bg-muted"
                    >
                        <Printer className="h-4 w-4" />
                        Imprimir / Guardar como PDF
                    </button>
                </div>
            </div>
        </ConsultaLayout>
    );
}
