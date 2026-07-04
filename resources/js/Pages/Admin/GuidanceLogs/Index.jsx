import PageHeader from '@/Components/PageHeader';
import ResponsiveTable from '@/Components/ResponsiveTable';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ logs = [] }) {
    const columns = [
        { key: 'student', label: 'Mahasiswa' },
        { key: 'department', label: 'Departemen' },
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
                    href={route('admin.guidance-logs.show', log.id)}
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
                    eyebrow="Overview akademik"
                    title="Guidance log overview"
                    description="Pantau logbook bimbingan sesuai scope departemen. Halaman ini bersifat read-only untuk admin/kadep."
                />
            }
        >
            <Head title="Guidance log overview" />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <ResponsiveTable
                        columns={columns}
                        rows={logs}
                        emptyTitle="Belum ada logbook dalam scope"
                        emptyDescription="Logbook mahasiswa departemen Anda akan muncul setelah dibuat dan disubmit."
                    />
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
