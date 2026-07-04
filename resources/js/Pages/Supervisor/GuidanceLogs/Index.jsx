import PageHeader from '@/Components/PageHeader';
import ResponsiveTable from '@/Components/ResponsiveTable';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ logs = [] }) {
    const columns = [
        { key: 'student', label: 'Mahasiswa' },
        {
            key: 'topic',
            label: 'Topik',
            render: (value) => <span className="font-semibold text-slate-950">{value}</span>,
        },
        { key: 'meeting_date', label: 'Tanggal' },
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
                    href={route('supervisor.guidance-logs.show', log.id)}
                    className="font-semibold text-emerald-700 hover:text-emerald-900"
                >
                    Review
                </Link>
            ),
        },
    ];

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Pembimbing"
                    title="Review logbook bimbingan"
                    description="Daftar logbook dari mahasiswa bimbingan aktif yang dapat dibaca, dikomentari, atau direview sesuai policy."
                />
            }
        >
            <Head title="Guidance reviews" />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <ResponsiveTable
                        columns={columns}
                        rows={logs}
                        emptyTitle="Tidak ada logbook menunggu review"
                        emptyDescription="Logbook submitted dari supervisee aktif akan muncul di sini."
                    />
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
