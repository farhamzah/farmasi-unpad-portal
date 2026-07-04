import EmptyState from '@/Components/EmptyState';
import PageHeader from '@/Components/PageHeader';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';

export default function Supervisor({ registrations = [] }) {
    const decide = (registration, decision) => {
        router.post(route('approvals.supervisor.store', registration.id), {
            decision,
            comments: decision === 'approved' ? 'Approved.' : 'Revision requested.',
        });
    };

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Approval seminar"
                    title="Approval pembimbing"
                    description="Review registrasi seminar dari mahasiswa bimbingan aktif."
                />
            }
        >
            <Head title="Supervisor approvals" />

            <ApprovalList registrations={registrations} onDecide={decide} allowReject={false} />
        </AuthenticatedLayout>
    );
}

function ApprovalList({ registrations, onDecide, allowReject }) {
    return (
        <div className="bg-slate-100 py-8">
            <div className="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
                {registrations.map((registration) => (
                    <div key={registration.id} className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
                        <div className="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <p className="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">
                                    {registration.student}
                                </p>
                                <h3 className="mt-2 font-semibold text-slate-950">{registration.title}</h3>
                                <p className="mt-1 text-sm text-slate-600">{registration.event}</p>
                            </div>
                            <div className="flex flex-wrap gap-2">
                                <button type="button" onClick={() => onDecide(registration, 'approved')} className="rounded-md bg-emerald-700 px-3 py-2 text-sm font-semibold text-white">
                                    Approve
                                </button>
                                <button type="button" onClick={() => onDecide(registration, 'revision_requested')} className="rounded-md bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-900">
                                    Minta revisi
                                </button>
                                {allowReject && (
                                    <button type="button" onClick={() => onDecide(registration, 'rejected')} className="rounded-md bg-red-100 px-3 py-2 text-sm font-semibold text-red-800">
                                        Reject
                                    </button>
                                )}
                            </div>
                        </div>
                    </div>
                ))}
                {registrations.length === 0 && (
                    <EmptyState
                        title="Tidak ada approval tertunda"
                        description="Registrasi mahasiswa bimbingan yang perlu direview akan muncul di sini."
                    />
                )}
            </div>
        </div>
    );
}
