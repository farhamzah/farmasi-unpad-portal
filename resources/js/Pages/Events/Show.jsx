import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Show({ event }) {
    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold text-slate-900">{event.title}</h2>}
        >
            <Head title={event.title} />

            <div className="py-8">
                <div className="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <section className="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="flex flex-wrap gap-2">
                            <span className="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                                {event.status}
                            </span>
                            <span className="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                                {event.mode}
                            </span>
                        </div>
                        <p className="mt-4 text-sm leading-6 text-slate-600">{event.description}</p>
                        <dl className="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                            <div>
                                <dt className="font-medium text-slate-500">Department</dt>
                                <dd className="mt-1 text-slate-900">{event.department}</dd>
                            </div>
                            <div>
                                <dt className="font-medium text-slate-500">Location</dt>
                                <dd className="mt-1 text-slate-900">{event.location || '-'}</dd>
                            </div>
                            <div>
                                <dt className="font-medium text-slate-500">Zoom link</dt>
                                <dd className="mt-1 break-all text-slate-900">{event.zoom_link || '-'}</dd>
                            </div>
                            <div>
                                <dt className="font-medium text-slate-500">Registration</dt>
                                <dd className="mt-1 text-slate-900">
                                    {event.accepts_registrations ? 'Open' : 'Closed'}
                                </dd>
                            </div>
                        </dl>
                    </section>

                    <div className="flex flex-wrap gap-3">
                        {event.accepts_registrations && (
                            <Link
                                href={route('events.register.create', event.id)}
                                className="inline-flex rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
                            >
                                Register seminar
                            </Link>
                        )}
                        <Link
                            href={event.attendance_url}
                            className="inline-flex rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Attendance
                        </Link>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
