import ConsultaLayout from '@/layouts/consulta-layout';
import { Link } from '@inertiajs/react';
import { ChevronLeft, Printer } from 'lucide-react';

// ─── Types ────────────────────────────────────────────────────────────────────

interface Caso {
    numero: string;
    fecha_registro: string | null;
    fecha_digitacion: string | null;
    fecha_vencimiento: string | null;
    fecha_finalizacion: string | null;
    tipo_caso: string | null;
    clasificacion: string | null;
    subclasificacion: string | null;
    medio_recepcion: string | null;
    paciente: string | null;
    paciente_contacto: string | null;
    historia_clinica: string | null;
    seguridad_social: string | null;
    condicion_usuario: string | null;
    eps: string | null;
    reclamante_id: string | null;
    reclamante_nombre: string | null;
    reclamante_extra: string | null;
    localizacion: string | null;
    area_causante: string | null;
    grupo_interes: string | null;
    prioridad: string | null;
    observaciones: string | null;
}

interface Atencion {
    estado: string | null;
    registro: string | null;
    atencion: string | null;
    hora_inicial: string | null;
    hora_final: string | null;
    dependencia: string | null;
    personal: string[];
    observaciones: string | null;
}

interface Props {
    caso: Caso;
    atenciones: Atencion[];
}

// ─── Sub-components ───────────────────────────────────────────────────────────

function Field({
    label,
    children,
    className = '',
}: {
    label: string;
    children?: React.ReactNode;
    className?: string;
}) {
    return (
        <div className={`min-w-0 ${className}`}>
            <dt className="text-[10px] font-semibold tracking-wide text-[#164ca3]/70 uppercase">
                {label}
            </dt>
            <dd className="mt-0.5 text-sm leading-snug break-words whitespace-pre-line text-gray-800">
                {children || '—'}
            </dd>
        </div>
    );
}

function SectionTitle({ children }: { children: React.ReactNode }) {
    return (
        <div className="rounded-t-md bg-[#164ca3] px-3 py-1.5">
            <h2 className="text-xs font-semibold tracking-wide text-white uppercase">{children}</h2>
        </div>
    );
}

// ─── Page ─────────────────────────────────────────────────────────────────────

export default function CasoShow({ caso, atenciones }: Props) {
    return (
        <ConsultaLayout title={`Caso ${caso.numero}`}>
            <div className="mx-auto max-w-5xl">
                {/* Barra de acciones */}
                <div className="mb-3 flex items-center justify-between print:hidden">
                    <Link
                        href="/casos"
                        className="inline-flex items-center gap-1 text-sm text-[#164ca3] hover:underline"
                    >
                        <ChevronLeft className="h-4 w-4" />
                        Volver
                    </Link>
                    <button
                        type="button"
                        onClick={() => window.print()}
                        className="inline-flex items-center gap-1 rounded-md border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50"
                    >
                        <Printer className="h-4 w-4" />
                        Imprimir
                    </button>
                </div>

                {/* Ficha de Caso */}
                <SectionTitle>Ficha de Caso</SectionTitle>
                <dl className="mb-4 grid grid-cols-2 gap-x-5 gap-y-2.5 rounded-b-md border border-t-0 border-blue-100 bg-white p-4 sm:grid-cols-3 lg:grid-cols-4">
                    <Field label="Número de Caso">{caso.numero}</Field>
                    <Field label="Tipo de Caso">{caso.tipo_caso}</Field>
                    <Field label="Prioridad">{caso.prioridad}</Field>
                    <Field label="Medio recepción">{caso.medio_recepcion}</Field>

                    <Field label="Fecha de registro">{caso.fecha_registro}</Field>
                    <Field label="Fecha de digitación">{caso.fecha_digitacion}</Field>
                    <Field label="Fecha de vencimiento">{caso.fecha_vencimiento}</Field>
                    <Field label="Fecha de finalización">{caso.fecha_finalizacion}</Field>

                    <Field label="Clasificación" className="col-span-2">
                        {caso.clasificacion}
                    </Field>
                    <Field label="Subclasificación" className="col-span-2">
                        {caso.subclasificacion}
                    </Field>

                    <Field label="Paciente" className="col-span-2">
                        {[caso.paciente, caso.paciente_contacto].filter(Boolean).join('\n')}
                    </Field>
                    <Field label="Acudiente/reclamante" className="col-span-2">
                        {[caso.reclamante_id, caso.reclamante_nombre, caso.reclamante_extra]
                            .filter(Boolean)
                            .join('\n')}
                    </Field>

                    <Field label="Número de Historia clínica">{caso.historia_clinica}</Field>
                    <Field label="Seguridad social">{caso.seguridad_social}</Field>
                    <Field label="Condición del usuario">{caso.condicion_usuario}</Field>
                    <Field label="Emp. aseguradora de salud">{caso.eps}</Field>

                    <Field label="Localización">{caso.localizacion}</Field>
                    <Field label="Area causante">{caso.area_causante}</Field>
                    <Field label="Grupo de interés" className="col-span-2">
                        {caso.grupo_interes}
                    </Field>

                    <Field
                        label="Observaciones"
                        className="col-span-2 sm:col-span-3 lg:col-span-4"
                    >
                        {caso.observaciones}
                    </Field>
                </dl>

                {/* Atenciones (solo si el caso tiene) */}
                {atenciones.length > 0 && (
                    <>
                        <SectionTitle>Atenciones</SectionTitle>
                        <div className="space-y-3 rounded-b-md border border-t-0 border-blue-100 bg-white p-4">
                            {atenciones.map((a, idx) => (
                                <div key={idx} className="rounded-md border border-gray-200 p-3">
                                    <div className="mb-2 flex flex-wrap items-center gap-2">
                                        <span className="rounded bg-[#164ca3]/10 px-2 py-0.5 text-xs font-semibold text-[#164ca3]">
                                            {a.estado || '—'}
                                        </span>
                                        {a.dependencia && (
                                            <span className="text-xs text-gray-500">
                                                {a.dependencia}
                                            </span>
                                        )}
                                    </div>
                                    <dl className="grid grid-cols-2 gap-x-5 gap-y-2 sm:grid-cols-4">
                                        <Field label="Registro">{a.registro}</Field>
                                        <Field label="Atención">{a.atencion}</Field>
                                        <Field label="Hora inicial">{a.hora_inicial}</Field>
                                        <Field label="Hora final">{a.hora_final}</Field>
                                        <Field label="Personal" className="col-span-2 sm:col-span-4">
                                            {a.personal.join('\n')}
                                        </Field>
                                        <Field
                                            label="Observaciones"
                                            className="col-span-2 sm:col-span-4"
                                        >
                                            {a.observaciones}
                                        </Field>
                                    </dl>
                                </div>
                            ))}
                        </div>
                    </>
                )}
            </div>
        </ConsultaLayout>
    );
}
