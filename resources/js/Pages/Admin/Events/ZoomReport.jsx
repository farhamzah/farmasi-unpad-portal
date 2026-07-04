import EmptyState from '@/Components/EmptyState';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PageHeader from '@/Components/PageHeader';
import PrimaryButton from '@/Components/PrimaryButton';
import SectionCard from '@/Components/SectionCard';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

const formatDate = (value) => {
    if (!value) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(value));
};

export default function ZoomReport({ event, latestReport = null, matchableUsers = [] }) {
    const { data, setData, post, processing, errors } = useForm({
        report: null,
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('admin.events.zoom-report.store', event.id), { forceFormData: true });
    };

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Validasi Zoom"
                    title="Laporan Presensi Zoom"
                    description={event.title}
                    actions={
                        <Link href={event.attendance_url} className="inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Kembali ke Presensi
                        </Link>
                    }
                    meta={
                        <div className="flex flex-wrap gap-2">
                            <StatusBadge value={event.mode} />
                            <StatusBadge value={event.status} />
                        </div>
                    }
                />
            }
        >
            <Head title={`Laporan Zoom - ${event.title}`} />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <SectionCard title="Konteks Event" description="CSV Zoom diproses untuk mencocokkan email peserta dan menghitung durasi kehadiran.">
                        <div className="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <p className="text-sm font-semibold text-emerald-700">{event.department}</p>
                                <h3 className="mt-1 text-2xl font-semibold text-slate-950">{event.title}</h3>
                                <p className="mt-2 text-sm text-slate-600">
                                    {event.mode} | {formatDate(event.starts_at)} - {formatDate(event.ends_at)}
                                </p>
                            </div>
                            <div className="rounded-md bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <p className="font-semibold text-slate-950">{event.duration_threshold_minutes} menit</p>
                                <p>Ambang durasi valid</p>
                            </div>
                        </div>
                    </SectionCard>

                    <SectionCard
                        title="Upload CSV Zoom"
                        description="Gunakan file CSV peserta Zoom. Data dummy/sample dapat disimpan di folder samples untuk uji coba."
                    >
                        <div className="rounded-lg border border-sky-200 bg-sky-50 p-4 text-sm leading-6 text-sky-900">
                            Kolom umum seperti name, email, join time, leave time, dan duration akan diproses. XLSX dan Zoom API belum diaktifkan di V1.
                        </div>
                        <form onSubmit={submit} className="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end">
                            <div className="min-w-0 flex-1">
                                <InputLabel htmlFor="report" value="CSV peserta Zoom" />
                                <input
                                    id="report"
                                    type="file"
                                    accept=".csv,text/csv"
                                    className="mt-1 block w-full min-w-0 rounded-md border border-gray-300 text-sm shadow-sm file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-700 focus:border-emerald-500 focus:ring-emerald-500"
                                    onChange={(e) => setData('report', e.target.files[0])}
                                />
                                <InputError message={errors.report} className="mt-2" />
                            </div>
                            <PrimaryButton disabled={processing || !data.report}>{processing ? 'Memproses...' : 'Proses CSV'}</PrimaryButton>
                        </form>
                    </SectionCard>

                    <section className="rounded-lg border border-slate-200 bg-white shadow-sm">
                        <div className="border-b border-slate-200 p-5">
                            <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h3 className="text-base font-semibold text-slate-950">Report Terbaru</h3>
                                    {latestReport ? (
                                        <p className="mt-1 text-sm text-slate-600">
                                            {latestReport.original_filename} | diproses {formatDate(latestReport.processed_at)}
                                        </p>
                                    ) : (
                                        <p className="mt-1 text-sm text-slate-600">Belum ada file Zoom yang diupload.</p>
                                    )}
                                </div>
                                {latestReport && (
                                    <StatusBadge value={latestReport.status} />
                                )}
                            </div>
                        </div>

                        {latestReport && (
                            <>
                                <div className="grid gap-3 border-b border-slate-200 p-5 text-sm sm:grid-cols-3">
                                    <Summary label="Total baris" value={latestReport.total_rows} />
                                    <Summary label="Matched" value={latestReport.matched_rows} />
                                    <Summary label="Unmatched" value={latestReport.unmatched_rows} />
                                </div>
                                {latestReport.error_message && (
                                    <p className="border-b border-rose-100 bg-rose-50 p-4 text-sm text-rose-800">
                                        {latestReport.error_message}
                                    </p>
                                )}
                                <div className="overflow-x-auto">
                                    <table className="min-w-full divide-y divide-slate-200 text-sm">
                                        <thead className="bg-slate-50 text-left text-slate-600">
                                            <tr>
                                                <th className="px-4 py-3 font-semibold">Peserta</th>
                                                <th className="px-4 py-3 font-semibold">Sesi</th>
                                                <th className="px-4 py-3 font-semibold">Match</th>
                                                <th className="px-4 py-3 font-semibold">Presensi</th>
                                                <th className="px-4 py-3 font-semibold">Aksi manual</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-100">
                                            {latestReport.rows.map((row) => (
                                                <ZoomReportRow key={row.id} row={row} matchableUsers={matchableUsers} />
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </>
                        )}
                        {!latestReport && (
                            <div className="p-5">
                                <EmptyState
                                    title="Belum ada laporan Zoom"
                                    description="Upload CSV untuk melihat ringkasan matched, unmatched, dan durasi peserta."
                                />
                            </div>
                        )}
                    </section>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function Summary({ label, value }) {
    return (
        <div className="rounded-md border border-slate-200 bg-slate-50 px-4 py-3">
            <p className="text-2xl font-semibold text-slate-950">{value}</p>
            <p className="text-slate-600">{label}</p>
        </div>
    );
}

function ZoomReportRow({ row, matchableUsers }) {
    const { data, setData, post, processing, errors } = useForm({
        user_id: '',
        notes: '',
    });
    const ignoreForm = useForm({
        notes: 'Ignored after manual review.',
    });

    const match = (e) => {
        e.preventDefault();
        post(route('admin.zoom-report-rows.match', row.id), { preserveScroll: true });
    };

    const ignore = () => {
        ignoreForm.post(route('admin.zoom-report-rows.ignore', row.id), { preserveScroll: true });
    };

    return (
        <tr>
            <td className="px-4 py-3 align-top">
                <p className="font-semibold text-slate-950">{row.name || '-'}</p>
                <p className="mt-1 text-slate-600">{row.email || '-'}</p>
            </td>
            <td className="px-4 py-3 align-top text-slate-600">
                <p>{formatDate(row.join_time)}</p>
                <p>{formatDate(row.leave_time)}</p>
                <p className="mt-1 font-semibold text-slate-900">{row.duration_minutes} menit</p>
            </td>
            <td className="px-4 py-3 align-top">
                <StatusBadge value={row.match_status} />
                <p className="mt-2 text-slate-600">{row.matched_user || '-'}</p>
            </td>
            <td className="px-4 py-3 align-top text-slate-600">
                {row.attendance_record_status ? <StatusBadge value={row.attendance_record_status} /> : <p>-</p>}
                {row.attendance_record_notes && <p className="mt-1 max-w-xs text-amber-700">{row.attendance_record_notes}</p>}
            </td>
            <td className="px-4 py-3 align-top">
                {row.match_status === 'unmatched' ? (
                    <div className="flex min-w-72 flex-col gap-2">
                        <form onSubmit={match} className="flex flex-col gap-2">
                            <select
                                className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                value={data.user_id}
                                onChange={(e) => setData('user_id', e.target.value)}
                            >
                                <option value="">Pilih user</option>
                                {matchableUsers.map((user) => (
                                    <option key={user.id} value={user.id}>
                                        {user.name} ({user.email})
                                    </option>
                                ))}
                            </select>
                            <input
                                className="rounded-md border-gray-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                placeholder="Catatan review"
                                value={data.notes}
                                onChange={(e) => setData('notes', e.target.value)}
                            />
                            <InputError message={errors.user_id || errors.notes} />
                            <button disabled={processing} className="rounded-md bg-slate-800 px-3 py-2 text-sm font-semibold text-white">
                                Match Baris
                            </button>
                        </form>
                        <button
                            type="button"
                            onClick={ignore}
                            disabled={ignoreForm.processing}
                            className="rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700"
                        >
                            Ignore Baris
                        </button>
                    </div>
                ) : (
                    <span className="text-sm text-slate-500">Tidak perlu aksi</span>
                )}
            </td>
        </tr>
    );
}
