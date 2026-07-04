import Checkbox from '@/Components/Checkbox';
import EmptyState from '@/Components/EmptyState';
import InputLabel from '@/Components/InputLabel';
import PageHeader from '@/Components/PageHeader';
import PrimaryButton from '@/Components/PrimaryButton';
import SectionCard from '@/Components/SectionCard';
import StatusBadge from '@/Components/StatusBadge';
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
        return 'Tidak ada jendela waktu';
    }

    return `${formatDate(opensAt)} - ${formatDate(closesAt)}`;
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
            header={
                <PageHeader
                    eyebrow="Manajemen presensi"
                    title="Presensi Event"
                    description={event.title}
                    actions={
                        <Link href={route('admin.events.index')} className="inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Kembali ke Event
                        </Link>
                    }
                    meta={
                        <div className="flex flex-wrap gap-2">
                            <StatusBadge value={event.status} />
                            <StatusBadge value={event.mode} />
                        </div>
                    }
                />
            }
        >
            <Head title={`Attendance - ${event.title}`} />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[0.95fr_1.4fr] lg:px-8">
                    <aside className="min-w-0 space-y-4">
                        <SectionCard title="Ringkasan Event" description="Pastikan sesi presensi hanya dibuka saat peserta sudah siap mengisi token.">
                            <p className="text-sm font-semibold text-emerald-700">{event.department}</p>
                            <h3 className="mt-1 text-xl font-semibold text-slate-950">{event.title}</h3>
                            <dl className="mt-4 grid gap-3 text-sm">
                                <div>
                                    <dt className="font-medium text-slate-500">Status</dt>
                                    <dd className="mt-1"><StatusBadge value={event.status} /></dd>
                                </div>
                                <div>
                                    <dt className="font-medium text-slate-500">Mode</dt>
                                    <dd className="mt-1"><StatusBadge value={event.mode} /></dd>
                                </div>
                                <div>
                                    <dt className="font-medium text-slate-500">Location</dt>
                                    <dd className="mt-1 text-slate-900">{event.location || '-'}</dd>
                                </div>
                            </dl>
                        </SectionCard>

                        <SectionCard title="Buat Sesi Presensi" description="Atur jendela waktu, validasi lokasi, dan validasi IP sesuai kebutuhan event.">
                        <form onSubmit={submit}>
                            <div className="mt-4 space-y-4">
                                <div>
                                    <InputLabel htmlFor="title" value="Judul sesi" />
                                    <TextInput id="title" className="mt-1 block w-full min-w-0" value={data.title} onChange={(e) => setData('title', e.target.value)} />
                                </div>
                                <div className="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <InputLabel htmlFor="opens_at" value="Dibuka pada" />
                                        <TextInput id="opens_at" type="datetime-local" className="mt-1 block w-full min-w-0" value={data.opens_at} onChange={(e) => setData('opens_at', e.target.value)} />
                                    </div>
                                    <div>
                                        <InputLabel htmlFor="closes_at" value="Ditutup pada" />
                                        <TextInput id="closes_at" type="datetime-local" className="mt-1 block w-full min-w-0" value={data.closes_at} onChange={(e) => setData('closes_at', e.target.value)} />
                                    </div>
                                </div>
                                <label className="flex items-center gap-2 text-sm text-slate-700">
                                    <Checkbox checked={data.require_location} onChange={(e) => setData('require_location', e.target.checked)} />
                                    Wajib validasi lokasi
                                </label>
                                <div className="grid gap-3 sm:grid-cols-3">
                                    <TextInput className="w-full min-w-0" placeholder="Latitude" value={data.latitude} onChange={(e) => setData('latitude', e.target.value)} />
                                    <TextInput className="w-full min-w-0" placeholder="Longitude" value={data.longitude} onChange={(e) => setData('longitude', e.target.value)} />
                                    <TextInput className="w-full min-w-0" placeholder="Radius meters" value={data.radius_meters} onChange={(e) => setData('radius_meters', e.target.value)} />
                                </div>
                                <label className="flex items-center gap-2 text-sm text-slate-700">
                                    <Checkbox checked={data.require_ip} onChange={(e) => setData('require_ip', e.target.checked)} />
                                    Wajib validasi IP
                                </label>
                                <textarea
                                    className="block min-h-20 w-full min-w-0 rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                    placeholder="IP atau CIDR yang diizinkan, pisahkan dengan koma atau baris baru"
                                    value={data.allowed_ip_ranges}
                                    onChange={(e) => setData('allowed_ip_ranges', e.target.value)}
                                />
                            </div>
                            <PrimaryButton className="mt-4" disabled={processing}>{processing ? 'Membuat...' : 'Buat Sesi'}</PrimaryButton>
                        </form>
                        </SectionCard>
                    </aside>

                    <main className="min-w-0 space-y-4">
                        <SectionCard title="Sesi Aktif" description={currentSession ? 'Bagikan URL atau token ini kepada peserta yang sudah login.' : 'Belum ada sesi presensi untuk event ini.'}>
                            <div className="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    {currentSession ? (
                                        <p className="text-base font-semibold text-slate-950">{currentSession.title}</p>
                                    ) : (
                                        <p className="text-sm text-slate-600">Buat sesi dari panel kiri untuk mulai menerima check-in.</p>
                                    )}
                                </div>
                                {currentSession && (
                                    <StatusBadge value={currentSession.status} />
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
                                            <dd className="mt-1 rounded-md bg-slate-50 p-3 font-mono text-xs break-all text-slate-900">{currentSession.attendance_url}</dd>
                                        </div>
                                        <div>
                                            <dt className="font-medium text-slate-500">Token</dt>
                                            <dd className="mt-1 inline-flex rounded-md bg-slate-950 px-3 py-2 font-mono text-lg font-semibold text-white">{currentSession.token || '-'}</dd>
                                        </div>
                                    </dl>
                                    <div className="flex flex-wrap gap-2">
                                        <button type="button" onClick={() => postAction('admin.attendance-sessions.open')} className="rounded-md bg-emerald-700 px-3 py-2 text-sm font-semibold text-white">Buka Sesi</button>
                                        <button type="button" onClick={() => postAction('admin.attendance-sessions.close')} className="rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white">Tutup Sesi</button>
                                        <button type="button" onClick={() => postAction('admin.attendance-sessions.rotate-token')} className="rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700">Rotate Token</button>
                                    </div>
                                </div>
                            )}
                            {event.zoom_report_url && (
                                <div className="mt-5 border-t border-slate-200 pt-4">
                                    <Link
                                        href={event.zoom_report_url}
                                        className="inline-flex rounded-md border border-sky-200 px-3 py-2 text-sm font-semibold text-sky-700 hover:bg-sky-50"
                                    >
                                        Kelola Laporan Zoom
                                    </Link>
                                </div>
                            )}
                        </SectionCard>

                        <section className="rounded-lg border border-slate-200 bg-white shadow-sm">
                            <div className="border-b border-slate-200 p-5">
                                <h3 className="text-base font-semibold text-slate-950">Record Presensi</h3>
                                <p className="mt-1 text-sm text-slate-600">Review manual tersedia untuk record yang perlu validasi ulang.</p>
                            </div>
                            {(currentSession?.records || []).length > 0 ? (
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-slate-200 text-sm">
                                    <thead className="bg-slate-50 text-left text-slate-600">
                                        <tr>
                                            <th className="px-4 py-3 font-semibold">Peserta</th>
                                            <th className="px-4 py-3 font-semibold">Check in/out</th>
                                            <th className="px-4 py-3 font-semibold">Validasi</th>
                                            <th className="px-4 py-3 font-semibold">Review</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-100">
                                        {(currentSession?.records || []).map((record) => (
                                            <AttendanceRecordRow key={record.id} record={record} statuses={recordStatuses} />
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                            ) : (
                                <div className="p-5">
                                    <EmptyState
                                        title="Belum ada record presensi"
                                        description="Record akan muncul setelah peserta melakukan check-in melalui URL atau token sesi."
                                    />
                                </div>
                            )}
                        </section>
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
                <p className="mt-2"><StatusBadge value={record.status} /></p>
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
                        Simpan Review
                    </button>
                </form>
            </td>
        </tr>
    );
}
