import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

const setupItems = [
    ['Auth scaffold', 'Local login and profile routes are ready.'],
    ['Database', 'PostgreSQL defaults are documented in .env.example.'],
    ['Queue and cache', 'Redis-ready configuration is present.'],
];

export default function Dashboard({ auth }) {
    return (
        <AuthenticatedLayout
            header={
                <div>
                    <p className="text-sm font-medium text-emerald-700">
                        Portal Seminar & Bimbingan Farmasi Unpad
                    </p>
                    <h2 className="mt-1 text-2xl font-semibold leading-tight text-slate-900">
                        Dashboard
                    </h2>
                </div>
            }
        >
            <Head title="Dashboard" />

            <div className="py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p className="text-sm font-medium text-slate-500">
                            Signed in as
                        </p>
                        <h3 className="mt-1 text-xl font-semibold text-slate-950">
                            {auth.user.name}
                        </h3>
                        <p className="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                            This is the EPIC-00 foundation dashboard. Future
                            epics will replace this placeholder with
                            role-specific seminar, approval, attendance, and
                            logbook workflows.
                        </p>
                    </div>

                    <div className="mt-6 grid gap-4 md:grid-cols-3">
                        {setupItems.map(([title, description]) => (
                            <div
                                key={title}
                                className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"
                            >
                                <div className="h-1.5 w-10 rounded bg-emerald-700" />
                                <h4 className="mt-4 text-base font-semibold text-slate-950">
                                    {title}
                                </h4>
                                <p className="mt-2 text-sm leading-6 text-slate-600">
                                    {description}
                                </p>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
