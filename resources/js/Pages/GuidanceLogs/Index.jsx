import PageHeader from '@/Components/PageHeader';
import ResponsiveTable from '@/Components/ResponsiveTable';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ logs = [] }) {
    const columns = [
        { key: 'meeting_date', label: 'Tanggal bimbingan' },
        {
            key: 'topic',
            label: 'Topik',
            render: (value) => <span className="font-semibold text-slate-950">{value}</span>,
        },
        {
            key: 'status',
            label: 'Status',
            render: (value) => <StatusBadge value={value} />,
        },
        {
            key: 'action',
            label: 'Aksi',
            render: (_, log) => (
                <Link
                    href={route('guidance-logs.show', log.id)}
                    className="font-semibold text-emerald-700 hover:text-emerald-900"
                >
                    Buka
                </Link>
            ),
        },
    ];

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Guidance logbook"
                    title="Logbook bimbingan saya"
                    description="Kelola draft, submit ke pembimbing, dan pantau status revisi atau approval."
                    actions={
                        <Link
                            href={route('guidance-logs.create')}
                            className="inline-flex justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                        >
                            Buat logbook
                        </Link>
                    }
                />
            }
        >
            <Head title="Guidance logbook" />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <ResponsiveTable
                        columns={columns}
                        rows={logs}
                        emptyTitle="Belum ada logbook"
                        emptyDescription="Buat draft bimbingan pertama untuk mencatat topik, arahan, action item, deadline, dan tautan dokumen Drive."
                    />
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
