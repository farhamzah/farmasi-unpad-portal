import PageHeader from '@/Components/PageHeader';
import ResponsiveTable from '@/Components/ResponsiveTable';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ events = [] }) {
    const columns = [
        {
            key: 'title',
            label: 'Event',
            render: (value, event) => (
                <div>
                    <p className="font-semibold text-slate-950">{value}</p>
                    <p className="mt-1 text-xs text-slate-500">{event.mode}</p>
                </div>
            ),
        },
        {
            key: 'department',
            label: 'Departemen',
            render: (value) => <span className="font-medium text-slate-700">{value}</span>,
        },
        {
            key: 'status',
            label: 'Status',
            render: (value) => <StatusBadge value={value} />,
        },
        {
            key: 'mode',
            label: 'Mode',
            render: (value) => <StatusBadge value={value} />,
        },
        {
            key: 'actions',
            label: 'Aksi',
            render: (_, event) => (
                <div className="flex flex-wrap gap-3">
                    <Link
                        href={route('admin.events.flyer.show', event.id)}
                        className="font-semibold text-emerald-700 hover:text-emerald-900"
                    >
                        Flyer
                    </Link>
                    {event.can_manage_attendance ? (
                        <Link
                            href={route('admin.events.attendance.show', event.id)}
                            className="font-semibold text-sky-700 hover:text-sky-900"
                        >
                            Attendance
                        </Link>
                    ) : (
                        <span
                            className="font-semibold text-slate-400"
                            title="Available after event approval or publication"
                        >
                            Attendance
                        </span>
                    )}
                </div>
            ),
        },
    ];

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Admin departemen"
                    title="Manajemen event"
                    description="Kelola event seminar, flyer, dan presensi dalam scope departemen Anda."
                    actions={
                        <Link
                            href={route('admin.events.create')}
                            className="inline-flex justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                        >
                            Buat event
                        </Link>
                    }
                />
            }
        >
            <Head title="Admin events" />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <ResponsiveTable
                        columns={columns}
                        rows={events}
                        emptyTitle="Belum ada event"
                        emptyDescription="Event yang dibuat oleh admin departemen akan tampil di sini bersama akses flyer dan attendance."
                    />
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
