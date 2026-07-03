import Checkbox from '@/Components/Checkbox';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router, useForm } from '@inertiajs/react';

const formatDate = (value) => {
    if (!value) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(value));
};

const formatWindow = (opensAt, closesAt) => {
    if (!opensAt && !closesAt) {
        return 'No time window';
    }

    return `${formatDate(opensAt)} - ${formatDate(closesAt)}`;
};

const statusClass = (status) => {
    if (['open', 'valid', 'manual_valid', 'checked_out'].includes(status)) {
        return 'bg-emerald-100 text-emerald-800';
    }

    if (['needs_review', 'draft'].includes(status)) {
        return 'bg-amber-100 text-amber-900';
    }

    return 'bg-slate-100 text-slate-700';
};

export default function Attendance({ event, currentSession = null, recordStatuses = [] }) {
    const { data, setData, post, processing } = useForm({
        title: `Presensi ${event.title}`,
        opens_at: '',
        closes_at: '',
        require_location: false,
        require_ip: false,
        allowed_ip_ranges: '',
        latitude: '',
        longitude: '',
        radius_meters: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('admin.events.attendance.sessions.store', event.id));
    };

    const postAction = (routeName) => {
        router.post(route(routeName, currentSession.id));
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold text-slate-900">Attendance management</h2>}
        >
            <Head title={`Attendance - ${event.title}`} />

            <div className="py-8">
                <div className="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[0.95fr_1.4fr] lg:px-8">
                    <aside className="min-w-0 space-y-4">
                        <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <p className="text-sm font-semibold text-emerald-700">{event.department}</p>
                            <h3 className="mt-1 text-xl font-semibold text-slate-950">{event.title}</h3>
                            <dl className="mt-4 grid gap-3 text-sm">
                                <div>
                                    <dt className="font-medium text-slate-500">Status</dt>
                                    <dd className="mt-1 text-slate-900">{event.status}</dd>
                                </div>
                                <div>
                                    <dt className="font-medium text-slate-500">Mode</dt>
                                    <dd className="mt-1 text-slate-900">{event.mode}</dd>
                                </div>
                                <div>
                                    <dt className="font-medium text-slate-500">Location</dt>
                                    <dd className="mt-1 text-slate-900">{event.location || '-'}</dd>
                                </div>
                            </dl>
                        </section>

                        <form onSubmit={submit} className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h3 className="text-base font-semibold text-slate-950">Create attendance session</h3>
                            <div className="mt-4 space-y-4">
                                <div>
                                    <InputLabel htmlFor="title" value="Title" />
                                    <TextInput id="title" className="mt-1 block w-full min-w-0" value={data.title} onChange={(e) => setData('title', e.target.value)} />
                                </div>
                                <div className="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <InputLabel htmlFor="opens_at" value="Opens at" />
                                        <TextInput id="opens_at" type="datetime-local" className="mt-1 block w-full min-w-0" value={data.opens_at} onChange={(e) => setData('opens_at', e.target.value)} />
                                    </div>
                                    <div>
                                        <InputLabel htmlFor="closes_at" value="Closes at" />
                                        <TextInput id="closes_at" type="datetime-local" className="mt-1 block w-full min-w-0" value={data.closes_at} onChange={(e) => setData('closes_at', e.target.value)} />
                                    </div>
                                </div>
                                <label className="flex items-center gap-2 text-sm text-slate-700">
                                    <Checkbox checked={data.require_location} onChange={(e) => setData('require_location', e.target.checked)} />
                                    Require location validation
                                </label>
                                <div className="grid gap-3 sm:grid-cols-3">
                                    <TextInput className="w-full min-w-0" placeholder="Latitude" value={data.latitude} onChange={(e) => setData('latitude', e.target.value)} />
                                    <TextInput className="w-full min-w-0" placeholder="Longitude" value={data.longitude} onChange={(e) => setData('longitude', e.target.value)} />
                                    <TextInput className="w-full min-w-0" placeholder="Radius meters" value={data.radius_meters} onChange={(e) => setData('radius_meters', e.target.value)} />
                                </div>
                                <label className="flex items-center gap-2 text-sm text-slate-700">
                                    <Checkbox checked={data.require_ip} onChange={(e) => setData('require_ip', e.target.checked)} />
                                    Require IP validation
                                </label>
                                <textarea
                                    className="block min-h-20 w-full min-w-0 rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                    placeholder="Allowed IPs or CIDR ranges, separated by comma or new line"
                                    value={data.allowed_ip_ranges}
                                    onChange={(e) => setData('allowed_ip_ranges', e.target.value)}
                                />
                            </div>
                            <PrimaryButton className="mt-4" disabled={processing}>Create session</PrimaryButton>
                        </form>
                    </aside>

                    <main className="min-w-0 space-y-4">
                        <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <div className="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <h3 className="text-base font-semibold text-slate-950">Current session</h3>
                                    {currentSession ? (
                                        <p className="mt-1 text-sm text-slate-600">{currentSession.title}</p>
                                    ) : (
                                        <p className="mt-1 text-sm text-slate-600">No attendance session yet.</p>
                                    )}
                                </div>
                                {currentSession && (
                                    <span className={`rounded-full px-3 py-1 text-xs font-semibold ${statusClass(currentSession.status)}`}>
                                        {currentSession.status}
                                    </span>
                                )}
                            </div>

                            {currentSession && (
                                <div className="mt-5 space-y-4">
                                    <dl className="grid gap-4 text-sm sm:grid-cols-2">
                                        <div>
                                            <dt className="font-medium text-slate-500">Window</dt>
                                            <dd className="mt-1 text-slate-900">{formatWindow(currentSession.opens_at, currentSession.closes_at)}</dd>
                                        </div>
                                        <div>
                                            <dt className="font-medium text-slate-500">Token expires</dt>
                                            <dd className="mt-1 text-slate-900">{formatDate(currentSession.token_expires_at)}</dd>
                                        </div>
                                        <div className="sm:col-span-2">
                                            <dt className="font-medium text-slate-500">Attendance URL</dt>
                                            <dd className="mt-1 break-all text-slate-900">{currentSession.attendance_url}</dd>
                                        </div>
                                        <div>
                                            <dt className="font-medium text-slate-500">Token</dt>
                                            <dd className="mt-1 font-mono text-lg font-semibold text-slate-950">{currentSession.token || '-'}</dd>
                                        </div>
                                    </dl>
                                    <div className="flex flex-wrap gap-2">
                                        <button type="button" onClick={() => postAction('admin.attendance-sessions.open')} className="rounded-md bg-emerald-700 px-3 py-2 text-sm font-semibold text-white">Open</button>
                                        <button type="button" onClick={() => postAction('admin.attendance-sessions.close')} className="rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white">Close</button>
                                        <button type="button" onClick={() => postAction('admin.attendance-sessions.rotate-token')} className="rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700">Rotate token</button>
                                    </div>
                                </div>
                            )}
                            {event.zoom_report_url && (
                                <div className="mt-5 border-t border-slate-200 pt-4">
                                    <Link
                                        href={event.zoom_report_url}
                                        className="inline-flex rounded-md border border-sky-200 px-3 py-2 text-sm font-semibold text-sky-700 hover:bg-sky-50"
                                    >
                                        Manage Zoom report
                                    </Link>
                                </div>
                            )}
                        </section>

                        <section className="rounded-lg border border-slate-200 bg-white shadow-sm">
                            <div className="border-b border-slate-200 p-5">
                                <h3 className="text-base font-semibold text-slate-950">Attendance records</h3>
                            </div>
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-slate-200 text-sm">
                                    <thead className="bg-slate-50 text-left text-slate-600">
                                        <tr>
                                            <th className="px-4 py-3 font-semibold">Participant</th>
                                            <th className="px-4 py-3 font-semibold">Check in/out</th>
                                            <th className="px-4 py-3 font-semibold">Validation</th>
                                            <th className="px-4 py-3 font-semibold">Review</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-100">
                                        {(currentSession?.records || []).map((record) => (
                                            <AttendanceRecordRow key={record.id} record={record} statuses={recordStatuses} />
                                        ))}
                                        {(!currentSession || currentSession.records.length === 0) && (
                                            <tr>
                                                <td className="px-4 py-4 text-slate-600" colSpan="4">No attendance records yet.</td>
                                            </tr>
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <Link href={route('admin.events.index')} className="inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                            Back to admin events
                        </Link>
                    </main>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function AttendanceRecordRow({ record, statuses }) {
    const { data, setData, post, processing } = useForm({
        status: 'manual_valid',
        review_notes: 'Manual attendance review.',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('admin.attendance-records.review', record.id), { preserveScroll: true });
    };

    return (
        <tr>
            <td className="px-4 py-3">
                <p className="font-semibold text-slate-950">{record.student || record.user}</p>
                <p className="mt-1 text-slate-600">{record.status}</p>
            </td>
            <td className="px-4 py-3 text-slate-600">
                {formatDate(record.check_in_at)}<br />
                {formatDate(record.check_out_at)}
            </td>
            <td className="px-4 py-3 text-slate-600">
                <p>Location: {record.location_valid === null ? '-' : record.location_valid ? 'valid' : 'review'}</p>
                <p>IP: {record.ip_valid === null ? '-' : record.ip_valid ? 'valid' : 'review'}</p>
                {record.validation_notes && <p className="mt-1 max-w-xs text-amber-700">{record.validation_notes}</p>}
            </td>
            <td className="px-4 py-3">
                <form onSubmit={submit} className="flex min-w-64 flex-col gap-2">
                    <select
                        className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        value={data.status}
                        onChange={(e) => setData('status', e.target.value)}
                    >
                        {statuses.map((status) => (
                            <option key={status} value={status}>{status}</option>
                        ))}
                    </select>
                    <TextInput value={data.review_notes} onChange={(e) => setData('review_notes', e.target.value)} />
                    <button disabled={processing} className="rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white">
                        Save review
                    </button>
                </form>
            </td>
        </tr>
    );
}
