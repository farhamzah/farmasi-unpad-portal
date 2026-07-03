import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

const badgeClass = (status) => {
    if (status === 'approved') return 'bg-emerald-100 text-emerald-800';
    if (status === 'submitted') return 'bg-sky-100 text-sky-800';
    if (status === 'revision_requested') return 'bg-amber-100 text-amber-900';
    if (status === 'cancelled') return 'bg-rose-100 text-rose-800';
    return 'bg-slate-100 text-slate-700';
};

export default function Index({ logs = [] }) {
    return (
        <AuthenticatedLayout header={<h2 className="text-xl font-semibold text-slate-900">My guidance logbook</h2>}>
            <Head title="Guidance logbook" />

            <div className="py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-4 flex justify-end">
                        <Link
                            href={route('guidance-logs.create')}
                            className="rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
                        >
                            Create log
                        </Link>
                    </div>

                    <div className="overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm">
                        <table className="min-w-full divide-y divide-slate-200 text-sm">
                            <thead className="bg-slate-50 text-left text-slate-600">
                                <tr>
                                    <th className="px-4 py-3 font-semibold">Meeting date</th>
                                    <th className="px-4 py-3 font-semibold">Topic</th>
                                    <th className="px-4 py-3 font-semibold">Status</th>
                                    <th className="px-4 py-3 font-semibold">Action</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {logs.map((log) => (
                                    <tr key={log.id}>
                                        <td className="px-4 py-3 text-slate-600">{log.meeting_date}</td>
                                        <td className="px-4 py-3 font-semibold text-slate-950">{log.topic}</td>
                                        <td className="px-4 py-3">
                                            <span className={`rounded-full px-3 py-1 text-xs font-semibold ${badgeClass(log.status)}`}>
                                                {log.status}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3">
                                            <Link href={route('guidance-logs.show', log.id)} className="font-semibold text-emerald-700 hover:text-emerald-900">
                                                Open
                                            </Link>
                                        </td>
                                    </tr>
                                ))}
                                {logs.length === 0 && (
                                    <tr>
                                        <td className="px-4 py-4 text-slate-600" colSpan="4">No guidance logs yet.</td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
