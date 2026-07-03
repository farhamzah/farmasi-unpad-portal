import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ events = [] }) {
    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold text-slate-900">Published events</h2>}
        >
            <Head title="Events" />

            <div className="py-8">
                <div className="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
                    {events.map((event) => (
                        <Link
                            key={event.id}
                            href={route('events.show', event.id)}
                            className="block rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50"
                        >
                            <div className="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h3 className="text-base font-semibold text-slate-950">{event.title}</h3>
                                    <p className="mt-1 text-sm text-slate-600">{event.department}</p>
                                </div>
                                <span className="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                                    {event.status}
                                </span>
                            </div>
                            <p className="mt-3 text-sm text-slate-600">
                                {event.mode} · {event.event_type}
                            </p>
                        </Link>
                    ))}

                    {events.length === 0 && (
                        <div className="rounded-lg border border-slate-200 bg-white p-6 text-sm text-slate-600 shadow-sm">
                            No published events yet.
                        </div>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
