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
            header={<h2 className="text-xl font-semibold text-slate-900">Supervisor approvals</h2>}
        >
            <Head title="Supervisor approvals" />

            <ApprovalList registrations={registrations} onDecide={decide} allowReject={false} />
        </AuthenticatedLayout>
    );
}

function ApprovalList({ registrations, onDecide, allowReject }) {
    return (
        <div className="py-8">
            <div className="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
                {registrations.map((registration) => (
                    <div key={registration.id} className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <div className="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <h3 className="font-semibold text-slate-950">{registration.title}</h3>
                                <p className="mt-1 text-sm text-slate-600">{registration.student} · {registration.event}</p>
                            </div>
                            <div className="flex flex-wrap gap-2">
                                <button type="button" onClick={() => onDecide(registration, 'approved')} className="rounded-md bg-emerald-700 px-3 py-2 text-sm font-semibold text-white">
                                    Approve
                                </button>
                                <button type="button" onClick={() => onDecide(registration, 'revision_requested')} className="rounded-md bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-900">
                                    Revision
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
                    <div className="rounded-lg border border-slate-200 bg-white p-6 text-sm text-slate-600 shadow-sm">
                        No pending approvals.
                    </div>
                )}
            </div>
        </div>
    );
}
