import { Head } from '@inertiajs/react';
import { useEffect } from 'react';

interface Props {
    title: string;
    children: React.ReactNode;
}

export default function ConsultaLayout({ title, children }: Props) {
    // Forzar modo claro mientras se usa este layout
    useEffect(() => {
        document.documentElement.classList.remove('dark');
    }, []);

    return (
        <div className="min-h-screen bg-gray-50 text-gray-900">
            <Head title={title} />

            {/* Header */}
            <header className="relative  overflow-hidden flex w-full  items-center ">
                <div className="mx-auto flex max-w-5xl text-white  bg-[#ffffff] rounded-3xl items-center gap-4 px-6 py-3">
                    <img src="/logo_empresa.png" alt="Logo HUV" className="h-14 w-auto" />
                    <div className="flex flex-col leading-tight">
                        <span className="text-base font-bold text-blue-800">
                            Hospital Universitario del Valle - Evaristo García
                        </span>
                        <span className="text-xs text-gray-500">
                            NIT 890303461-2 · Calle 5 # 36-08 Cali - Colombia. Tels: 6206000
                        </span>
                        <span className="text-xs text-gray-400">
                            Sistema de Gestión de Casos — Consulta
                        </span>
                    </div>
                </div>
            </header>

            {/* Contenido */}
            <main className="mx-auto max-w-5xl px-6 py-6">
                {children}
            </main>
        </div>
    );
}
