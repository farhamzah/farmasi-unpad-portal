import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ events = [] }) {
    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold text-slate-900">Admin events</h2>}
        >
            <Head title="Admin events" />

            <div className="py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-4 flex justify-end">
                        <Link
                            href={route('admin.events.create')}
                            className="rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
                        >
                            Create event
                        </Link>
                    </div>
                    <div className="overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm">
                        <table className="min-w-full divide-y divide-slate-200 text-sm">
                            <thead className="bg-slate-50 text-left text-slate-600">
                                <tr>
                                    <th className="px-4 py-3 font-semibold">Title</th>
                                    <th className="px-4 py-3 font-semibold">Department</th>
                                    <th className="px-4 py-3 font-semibold">Status</th>
                                    <th className="px-4 py-3 font-semibold">Mode</th>
                                    <th className="px-4 py-3 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {events.map((event) => (
                                    <tr key={event.id}>
                                        <td className="px-4 py-3 text-slate-950">{event.title}</td>
                                        <td className="px-4 py-3 text-slate-600">{event.department}</td>
                                        <td className="px-4 py-3 text-slate-600">{event.status}</td>
                                        <td className="px-4 py-3 text-slate-600">{event.mode}</td>
                                        <td className="px-4 py-3">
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
                                                    <span className="font-semibold text-slate-400" title="Available after event approval or publication">
                                                        Attendance
                                                    </span>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                                {events.length === 0 && (
                                    <tr>
                                        <td className="px-4 py-4 text-slate-600" colSpan="5">No events yet.</td>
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
