import EmptyState from '@/Components/EmptyState';
import PageHeader from '@/Components/PageHeader';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ events = [] }) {
    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Seminar & event"
                    title="Event terbit"
                    description="Daftar seminar dan kegiatan yang dapat diakses oleh sivitas setelah login."
                />
            }
        >
            <Head title="Events" />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    {events.length > 0 ? (
                        <div className="grid gap-4 lg:grid-cols-2">
                            {events.map((event) => (
                                <Link
                                    key={event.id}
                                    href={route('events.show', event.id)}
                                    className="group rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60 transition hover:border-emerald-200 hover:bg-emerald-50/60"
                                >
                                    <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                        <div>
                                            <p className="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">
                                                {event.department}
                                            </p>
                                            <h3 className="mt-2 text-lg font-semibold text-slate-950">
                                                {event.title}
                                            </h3>
                                            <p className="mt-3 text-sm leading-6 text-slate-600">
                                                {event.mode} / {event.event_type}
                                            </p>
                                        </div>
                                        <StatusBadge value={event.status} />
                                    </div>

                                    <div className="mt-5 inline-flex text-sm font-semibold text-emerald-800">
                                        Lihat detail
                                    </div>
                                </Link>
                            ))}
                        </div>
                    ) : (
                        <EmptyState
                            title="Belum ada event terbit"
                            description="Event yang sudah dipublikasikan akan tampil di sini setelah admin departemen menyelesaikan workflow."
                        />
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
