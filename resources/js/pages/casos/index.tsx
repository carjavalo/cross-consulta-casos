import ConsultaLayout from '@/layouts/consulta-layout';
import { router } from '@inertiajs/react';
import { Search } from 'lucide-react';
import { useState } from 'react';

interface Reciente {
    ordenumeros: string;
    procnombres: string | null;
    ordeestaacs: string | null;
    ordefecregd: string | null;
}

interface Props {
    error?: string | null;
    recientes?: Reciente[];
}

export default function CasosIndex({ error, recientes = [] }: Props) {
    const [search, setSearch] = useState('');

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        const value = search.trim();
        if (!value) return;
        router.get(`/casos/${encodeURIComponent(value)}`);
    };

    return (
        <ConsultaLayout title="Consulta de Caso">
            <div className="mx-auto flex max-w-2xl flex-col gap-6 pt-12">
                <div className="text-center">
                    <h1 className="text-2xl font-bold text-[#164ca3]">Consulta de Ficha de Caso</h1>
                    <p className="mt-2 text-sm text-gray-500">
                        Ingresa el número de caso para consultar su ficha completa.
                    </p>
                </div>

                <form onSubmit={handleSearch} className="flex gap-2">
                    <div className="relative flex-1">
                        <Search className="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                        <input
                            type="text"
                            placeholder="Ej. ORD-2026-001"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            autoFocus
                            className="h-11 w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-9 text-sm placeholder:text-gray-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        />
                    </div>
                    <button
                        type="submit"
                        className="inline-flex h-11 items-center rounded-md bg-blue-700 px-5 py-2 text-sm font-medium text-white hover:bg-blue-800 disabled:opacity-50"
                        disabled={!search.trim()}
                    >
                        Buscar
                    </button>
                </form>

                {error && (
                    <div className="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {error}
                    </div>
                )}

                {recientes.length > 0 && (
                    <div className="mt-2">
                        <p className="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Casos recientes
                        </p>
                        <ul className="divide-y divide-gray-100 overflow-hidden rounded-md border border-gray-200 bg-white">
                            {recientes.map((r) => (
                                <li key={r.ordenumeros}>
                                    <button
                                        type="button"
                                        onClick={() => router.get(`/casos/${encodeURIComponent(r.ordenumeros)}`)}
                                        className="flex w-full items-center justify-between gap-3 px-4 py-2.5 text-left text-sm hover:bg-blue-50"
                                    >
                                        <span className="font-medium text-[#164ca3]">{r.ordenumeros}</span>
                                        <span className="flex-1 truncate text-gray-600">{r.procnombres ?? '—'}</span>
                                        <span className="text-xs text-gray-400">
                                            {r.ordefecregd ? new Date(r.ordefecregd).toLocaleDateString('es-CO') : ''}
                                        </span>
                                    </button>
                                </li>
                            ))}
                        </ul>
                    </div>
                )}
            </div>
        </ConsultaLayout>
    );
}
