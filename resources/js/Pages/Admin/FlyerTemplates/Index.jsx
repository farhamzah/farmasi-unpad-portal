import EmptyState from '@/Components/EmptyState';
import PageHeader from '@/Components/PageHeader';
import ResponsiveTable from '@/Components/ResponsiveTable';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ templates = [] }) {
    const columns = [
        {
            header: 'Template',
            render: (template) => (
                <div>
                    <p className="font-semibold text-slate-950">{template.name}</p>
                    <p className="mt-1 max-w-xl text-slate-600">{template.description || 'Tidak ada deskripsi.'}</p>
                </div>
            ),
        },
        { header: 'Kode', render: (template) => <span className="font-mono text-xs text-slate-600">{template.code}</span> },
        {
            header: 'Status',
            render: (template) => (
                <StatusBadge tone={template.is_active ? 'bg-emerald-50 text-emerald-800 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-slate-200'}>
                    {template.is_active ? 'Aktif' : 'Nonaktif'}
                </StatusBadge>
            ),
        },
        { header: 'Pembuat', render: (template) => template.creator || '-' },
    ];

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Administrasi flyer"
                    title="Template Flyer"
                    description="Kelola template dasar untuk flyer seminar. Template hanya dapat dibuat oleh super admin."
                    actions={
                        <Link
                            href={route('admin.flyer-templates.create')}
                            className="inline-flex justify-center rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                        >
                            Buat Template
                        </Link>
                    }
                />
            }
        >
            <Head title="Template Flyer" />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    {templates.length > 0 ? (
                        <ResponsiveTable columns={columns} rows={templates} />
                    ) : (
                        <EmptyState
                            title="Belum ada template flyer"
                            description="Buat template pertama agar admin dapat menghasilkan preview flyer dari data event."
                            action={
                                <Link
                                    href={route('admin.flyer-templates.create')}
                                    className="inline-flex rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
                                >
                                    Buat Template
                                </Link>
                            }
                        />
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
