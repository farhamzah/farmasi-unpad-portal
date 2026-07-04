import EmptyState from '@/Components/EmptyState';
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
        dateStyle: 'full',
        timeStyle: 'short',
    }).format(new Date(value));
};

const previewFromEvent = (event) => ({
    brand: {
        faculty: 'Fakultas Farmasi',
        institution: 'Universitas Padjadjaran',
        template_name: null,
    },
    event: {
        title: event.title,
        description: event.description,
        department: event.department,
        event_type: event.event_type,
        schedule_type: event.schedule_type,
        mode: event.mode,
        location: event.location,
        starts_at: event.starts_at,
        ends_at: event.ends_at,
        status: event.status,
        event_detail_placeholder: 'Open event detail after login.',
    },
    registration: event.registration ?? {
        submitted_count: 0,
        presenters: [],
    },
    export: {
        format: 'html_preview',
        note: 'PDF and image export are deferred until a rendering dependency is selected.',
    },
});

export default function Flyer({ event, templates = [], latestFlyer = null, flyerHistory = [] }) {
    const { data, setData, post, processing } = useForm({
        flyer_template_id: latestFlyer?.template?.id ?? templates[0]?.id ?? '',
    });

    const snapshot = latestFlyer?.content_snapshot ?? previewFromEvent(event);
    const presenters = snapshot.registration?.presenters ?? [];

    const submit = (e) => {
        e.preventDefault();
        post(route('admin.events.flyer.generate', event.id));
    };

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Publikasi seminar"
                    title="Preview Flyer Event"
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
            <Head title={`Flyer - ${event.title}`} />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1.5fr_0.9fr] lg:px-8">
                    <SectionCard
                        title="Flyer Preview"
                        description="Preview HTML menggunakan snapshot data event. Link Zoom tidak ditampilkan di flyer."
                    >
                        {!latestFlyer && (
                            <div className="mb-5 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                                Belum ada flyer yang digenerate. Preview di bawah memakai data event terkini sebagai simulasi.
                            </div>
                        )}

                        <div className="mx-auto max-w-2xl overflow-hidden rounded-lg border border-emerald-900 bg-white shadow-sm">
                            <div className="bg-slate-950 px-6 py-5 text-white">
                                <p className="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-300">
                                    {snapshot.brand?.faculty}
                                </p>
                                <p className="mt-1 text-sm text-slate-200">
                                    {snapshot.brand?.institution}
                                </p>
                            </div>

                            <div className="space-y-6 p-6">
                                <div className="border-b border-slate-200 pb-6">
                                    <div className="flex flex-wrap gap-2">
                                        <StatusBadge value={snapshot.event?.event_type} />
                                        <StatusBadge value={snapshot.event?.mode} />
                                    </div>
                                    <h3 className="mt-4 text-2xl font-bold leading-tight text-slate-950 sm:text-4xl">
                                        {snapshot.event?.title}
                                    </h3>
                                    <p className="mt-4 text-sm leading-6 text-slate-600">
                                        {snapshot.event?.description || 'Informasi acara akan diumumkan melalui portal.'}
                                    </p>
                                </div>

                                <dl className="grid gap-4 rounded-lg bg-slate-50 p-4 text-sm sm:grid-cols-2">
                                    <FlyerInfo label="Departemen" value={snapshot.event?.department} />
                                    <FlyerInfo label="Jadwal" value={formatDate(snapshot.event?.starts_at)} />
                                    <FlyerInfo label="Mode" value={snapshot.event?.mode} />
                                    <FlyerInfo label="Jenis event" value={snapshot.event?.event_type} />
                                    <FlyerInfo label="Lokasi" value={snapshot.event?.location} />
                                    <FlyerInfo label="Registrasi" value={`${snapshot.registration?.submitted_count ?? 0} pendaftar submitted`} />
                                </dl>

                                <div>
                                    <h4 className="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        Presenter / registrasi
                                    </h4>
                                    <div className="mt-3 space-y-2">
                                        {presenters.map((presenter, index) => (
                                            <div key={`${presenter.presentation_title}-${index}`} className="rounded-md border border-slate-200 p-3 text-sm">
                                                <p className="font-semibold text-slate-950">
                                                    {presenter.presentation_title}
                                                </p>
                                                <p className="mt-1 text-slate-600">
                                                    {presenter.student_name || '-'} / {presenter.primary_supervisor || '-'}
                                                </p>
                                            </div>
                                        ))}
                                        {presenters.length === 0 && (
                                            <div className="rounded-md border border-dashed border-slate-300 p-3 text-sm text-slate-600">
                                                Data presenter akan muncul setelah registrasi seminar masuk.
                                            </div>
                                        )}
                                    </div>
                                </div>

                                <div className="flex flex-col items-start justify-between gap-4 rounded-lg border border-slate-200 p-4 sm:flex-row sm:items-center">
                                    <div>
                                        <p className="text-sm font-semibold text-slate-950">Event detail</p>
                                        <p className="mt-1 text-sm text-slate-600">
                                            {snapshot.event?.event_detail_placeholder}
                                        </p>
                                    </div>
                                    <div className="grid h-20 w-20 place-items-center rounded-md border border-slate-300 text-center text-xs font-semibold text-slate-500">
                                        QR / LINK
                                    </div>
                                </div>
                            </div>
                        </div>
                    </SectionCard>

                    <aside className="space-y-4">
                        <SectionCard
                            title="Buat Flyer"
                            description="Membuat snapshot baru dari data event. Riwayat flyer lama tetap tersimpan."
                        >
                            <form onSubmit={submit} className="space-y-4">
                                <div className="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm leading-6 text-emerald-900">
                                    Flyer hanya memuat informasi publik event. Link Zoom tetap hanya tersedia setelah login.
                                </div>

                                <label className="block text-sm font-medium text-slate-700" htmlFor="flyer_template_id">
                                    Template
                                </label>
                                <select
                                    id="flyer_template_id"
                                    className="block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                    value={data.flyer_template_id}
                                    onChange={(e) => setData('flyer_template_id', e.target.value)}
                                >
                                    <option value="">Template snapshot default</option>
                                    {templates.map((template) => (
                                        <option key={template.id} value={template.id}>
                                            {template.name}
                                        </option>
                                    ))}
                                </select>

                                <PrimaryButton className="w-full justify-center sm:w-auto" disabled={processing}>
                                    {processing ? 'Membuat flyer...' : 'Buat Flyer'}
                                </PrimaryButton>
                            </form>
                        </SectionCard>

                        <SectionCard title="Export" description="Preview HTML tersedia sekarang. Export PDF atau gambar belum diaktifkan agar fondasi tetap ringan untuk pilot." />

                        <SectionCard title="Riwayat Flyer" description="Snapshot terbaru berada di bagian preview.">
                            <div className="mt-3 space-y-2 text-sm">
                                {flyerHistory.map((flyer) => (
                                    <div key={flyer.id} className="rounded-md border border-slate-200 p-3">
                                        <p className="font-semibold text-slate-950">{flyer.title}</p>
                                        <div className="mt-2 flex flex-wrap items-center gap-2 text-slate-600">
                                            <StatusBadge value={flyer.status} />
                                            <span>{formatDate(flyer.generated_at)}</span>
                                        </div>
                                    </div>
                                ))}
                                {flyerHistory.length === 0 && (
                                    <EmptyState
                                        title="Belum ada flyer"
                                        description="Buat flyer pertama untuk menyimpan snapshot event."
                                    />
                                )}
                            </div>
                        </SectionCard>
                    </aside>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function FlyerInfo({ label, value }) {
    return (
        <div>
            <dt className="font-semibold text-slate-500">{label}</dt>
            <dd className="mt-1 text-slate-950">{value || '-'}</dd>
        </div>
    );
}
