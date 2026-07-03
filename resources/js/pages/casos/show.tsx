import ConsultaLayout from '@/layouts/consulta-layout';
import { Head, Link } from '@inertiajs/react';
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

function Row({ label, children }: { label: string; children?: React.ReactNode }) {
    return (
        <div className="flex flex-col gap-0.5 border-b border-blue-50 py-1.5 sm:flex-row sm:gap-2">
            <dt className="font-medium text-[#164ca3] sm:w-64 sm:shrink-0">{label}</dt>
            <span className="hidden text-gray-400 sm:inline">:</span>
            <dd className="flex-1 whitespace-pre-line text-gray-800">{children}</dd>
        </div>
    );
}

function SectionTitle({ children }: { children: React.ReactNode }) {
    return (
        <div className="mt-6 rounded-t-lg bg-[#164ca3] px-4 py-2 first:mt-0">
            <h2 className="text-sm font-semibold uppercase tracking-wide text-white">{children}</h2>
        </div>
    );
}

// ─── Page ─────────────────────────────────────────────────────────────────────

export default function CasoShow({ caso, atenciones }: Props) {
    return (
        <ConsultaLayout title={`Caso ${caso.numero}`}>
            <Head title={`Caso ${caso.numero}`} />

            <div className="mx-auto max-w-4xl">
                {/* Barra de acciones */}
                <div className="mb-4 flex items-center justify-between print:hidden">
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
                <dl className="rounded-b-lg border border-t-0 border-blue-100 px-4 py-2">
                    <Row label="Número de Caso">{caso.numero}</Row>
                    <Row label="Fecha de registro">{caso.fecha_registro}</Row>
                    <Row label="Fecha de digitación">{caso.fecha_digitacion}</Row>
                    <Row label="Fecha de vencimiento">{caso.fecha_vencimiento}</Row>
                    <Row label="Fecha de finalización">{caso.fecha_finalizacion}</Row>
                    <Row label="Tipo de Caso">{caso.tipo_caso}</Row>
                    <Row label="Clasificación">{caso.clasificacion}</Row>
                    <Row label="Subclasificación">{caso.subclasificacion}</Row>
                    <Row label="Medio recepción">{caso.medio_recepcion}</Row>
                    <Row label="Paciente">
                        {caso.paciente}
                        {caso.paciente_contacto && (
                            <>
                                {'\n'}
                                {caso.paciente_contacto}
                            </>
                        )}
                    </Row>
                    <Row label="Número de Historia clínica">{caso.historia_clinica}</Row>
                    <Row label="Seguridad social">{caso.seguridad_social}</Row>
                    <Row label="Condición del usuario">{caso.condicion_usuario}</Row>
                    <Row label="Emp. aseguradora de salud">{caso.eps}</Row>
                    <Row label="Acudiente/reclamante">
                        {[caso.reclamante_id, caso.reclamante_nombre, caso.reclamante_extra]
                            .filter(Boolean)
                            .join('\n')}
                    </Row>
                    <Row label="Localización">{caso.localizacion}</Row>
                    <Row label="Area causante">{caso.area_causante}</Row>
                    <Row label="Grupo de interés">{caso.grupo_interes}</Row>
                    <Row label="Prioridad">{caso.prioridad}</Row>
                    <div className="py-2">
                        <span className="font-medium text-[#164ca3]">Observaciones : </span>
                        <span className="whitespace-pre-line text-gray-800">{caso.observaciones}</span>
                    </div>
                </dl>

                {/* Atenciones (solo si el caso tiene) */}
                {atenciones.length > 0 && (
                    <>
                        <SectionTitle>Atenciones</SectionTitle>
                        <div className="space-y-4 rounded-b-lg border border-t-0 border-blue-100 p-4">
                            {atenciones.map((a, idx) => (
                                <dl
                                    key={idx}
                                    className="rounded-md border border-gray-200 px-4 py-2"
                                >
                                    <Row label="Estado">{a.estado}</Row>
                                    <Row label="Registro">{a.registro}</Row>
                                    <Row label="Atención">{a.atencion}</Row>
                                    <Row label="Hora inicial">{a.hora_inicial}</Row>
                                    <Row label="Hora final">{a.hora_final}</Row>
                                    <Row label="Dependencia">{a.dependencia}</Row>
                                    <Row label="Personal">{a.personal.join('\n')}</Row>
                                    <div className="py-2">
                                        <span className="font-medium text-[#164ca3]">Observaciones</span>
                                        <p className="mt-0.5 whitespace-pre-line text-gray-800">
                                            {a.observaciones}
                                        </p>
                                    </div>
                                </dl>
                            ))}
                        </div>
                    </>
                )}
            </div>
        </ConsultaLayout>
    );
}
