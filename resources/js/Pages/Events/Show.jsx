import PageHeader from '@/Components/PageHeader';
import SectionCard from '@/Components/SectionCard';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Show({ event }) {
    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow={event.department}
                    title={event.title}
                    description="Detail event, akses registrasi, dan halaman presensi untuk sivitas yang sudah login."
                    meta={
                        <div className="flex flex-wrap gap-2">
                            <StatusBadge value={event.status} />
                            <StatusBadge value={event.mode} />
                        </div>
                    }
                />
            }
        >
            <Head title={event.title} />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <SectionCard
                        title="Informasi event"
                        description={event.description || 'Detail singkat event belum diisi.'}
                    >
                        <dl className="grid gap-4 text-sm sm:grid-cols-2">
                            <InfoItem label="Departemen" value={event.department} />
                            <InfoItem label="Mode" value={event.mode} />
                            <InfoItem label="Lokasi" value={event.location || '-'} />
                            <InfoItem
                                label="Registrasi"
                                value={event.accepts_registrations ? 'Dibuka' : 'Ditutup'}
                            />
                            <div className="sm:col-span-2">
                                <dt className="text-sm font-semibold text-slate-500">
                                    Zoom link
                                </dt>
                                <dd className="mt-1 break-all text-sm font-medium text-slate-900">
                                    {event.zoom_link || '-'}
                                </dd>
                            </div>
                        </dl>
                    </SectionCard>

                    <SectionCard
                        title="Aksi"
                        description="Pilih aksi sesuai kebutuhan dan status event."
                    >
                        <div className="flex flex-col gap-3 sm:flex-row">
                            {event.accepts_registrations && (
                                <Link
                                    href={route('events.register.create', event.id)}
                                    className="inline-flex justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                                >
                                    Daftar seminar
                                </Link>
                            )}
                            <Link
                                href={event.attendance_url}
                                className="inline-flex justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                Buka presensi
                            </Link>
                            <Link
                                href={route('events.index')}
                                className="inline-flex justify-center rounded-md border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-white"
                            >
                                Kembali ke event
                            </Link>
                        </div>
                    </SectionCard>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function InfoItem({ label, value }) {
    return (
        <div className="rounded-md border border-slate-200 bg-slate-50 px-4 py-3">
            <dt className="text-sm font-semibold text-slate-500">{label}</dt>
            <dd className="mt-1 text-sm font-medium text-slate-900">{value}</dd>
        </div>
    );
}
