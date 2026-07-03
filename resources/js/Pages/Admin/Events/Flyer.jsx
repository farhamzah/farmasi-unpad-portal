import PrimaryButton from '@/Components/PrimaryButton';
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
            header={<h2 className="text-xl font-semibold text-slate-900">Event flyer</h2>}
        >
            <Head title={`Flyer - ${event.title}`} />

            <div className="py-8">
                <div className="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1.5fr_0.9fr] lg:px-8">
                    <section className="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                        <div className="mx-auto max-w-2xl overflow-hidden rounded-lg border border-emerald-900 bg-white shadow-sm">
                            <div className="bg-emerald-900 px-6 py-5 text-white">
                                <p className="text-sm font-semibold uppercase tracking-wide">
                                    {snapshot.brand?.faculty}
                                </p>
                                <p className="text-sm text-emerald-100">
                                    {snapshot.brand?.institution}
                                </p>
                            </div>

                            <div className="space-y-6 p-6">
                                <div>
                                    <p className="text-xs font-semibold uppercase tracking-wide text-emerald-700">
                                        {snapshot.event?.event_type} / {snapshot.event?.mode}
                                    </p>
                                    <h3 className="mt-2 text-2xl font-bold leading-tight text-slate-950 sm:text-3xl">
                                        {snapshot.event?.title}
                                    </h3>
                                    <p className="mt-3 text-sm leading-6 text-slate-600">
                                        {snapshot.event?.description || 'Informasi acara akan diumumkan melalui portal.'}
                                    </p>
                                </div>

                                <dl className="grid gap-4 rounded-lg bg-slate-50 p-4 text-sm sm:grid-cols-2">
                                    <div>
                                        <dt className="font-semibold text-slate-500">Department</dt>
                                        <dd className="mt-1 text-slate-950">{snapshot.event?.department || '-'}</dd>
                                    </div>
                                    <div>
                                        <dt className="font-semibold text-slate-500">Schedule</dt>
                                        <dd className="mt-1 text-slate-950">{formatDate(snapshot.event?.starts_at)}</dd>
                                    </div>
                                    <div>
                                        <dt className="font-semibold text-slate-500">Mode</dt>
                                        <dd className="mt-1 text-slate-950">{snapshot.event?.mode || '-'}</dd>
                                    </div>
                                    <div>
                                        <dt className="font-semibold text-slate-500">Event type</dt>
                                        <dd className="mt-1 text-slate-950">{snapshot.event?.event_type || '-'}</dd>
                                    </div>
                                    <div>
                                        <dt className="font-semibold text-slate-500">Location</dt>
                                        <dd className="mt-1 text-slate-950">{snapshot.event?.location || '-'}</dd>
                                    </div>
                                    <div>
                                        <dt className="font-semibold text-slate-500">Registration</dt>
                                        <dd className="mt-1 text-slate-950">
                                            {snapshot.registration?.submitted_count ?? 0} submitted
                                        </dd>
                                    </div>
                                </dl>

                                <div>
                                    <h4 className="text-sm font-semibold uppercase tracking-wide text-slate-500">
                                        Presenter data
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
                                                Presenter data will appear after seminar registrations are submitted.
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
                    </section>

                    <aside className="space-y-4">
                        <form onSubmit={submit} className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h3 className="text-base font-semibold text-slate-950">Generate flyer</h3>
                            <p className="mt-2 text-sm leading-6 text-slate-600">
                                Generation stores a fresh event snapshot. Existing generated flyers remain in history.
                            </p>

                            <label className="mt-4 block text-sm font-medium text-slate-700" htmlFor="flyer_template_id">
                                Template
                            </label>
                            <select
                                id="flyer_template_id"
                                className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                value={data.flyer_template_id}
                                onChange={(e) => setData('flyer_template_id', e.target.value)}
                            >
                                <option value="">Default snapshot template</option>
                                {templates.map((template) => (
                                    <option key={template.id} value={template.id}>
                                        {template.name}
                                    </option>
                                ))}
                            </select>

                            <PrimaryButton className="mt-4" disabled={processing}>
                                Generate flyer
                            </PrimaryButton>
                        </form>

                        <div className="rounded-lg border border-slate-200 bg-white p-5 text-sm shadow-sm">
                            <h3 className="font-semibold text-slate-950">Export</h3>
                            <p className="mt-2 leading-6 text-slate-600">
                                HTML preview is available now. PDF and image export are deferred until a rendering dependency is selected.
                            </p>
                        </div>

                        <div className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h3 className="text-base font-semibold text-slate-950">Recent flyer history</h3>
                            <div className="mt-3 space-y-2 text-sm">
                                {flyerHistory.map((flyer) => (
                                    <div key={flyer.id} className="rounded-md border border-slate-200 p-3">
                                        <p className="font-semibold text-slate-950">{flyer.title}</p>
                                        <p className="mt-1 text-slate-600">
                                            {flyer.status} / {formatDate(flyer.generated_at)}
                                        </p>
                                    </div>
                                ))}
                                {flyerHistory.length === 0 && (
                                    <p className="text-slate-600">No generated flyers yet.</p>
                                )}
                            </div>
                        </div>

                        <Link
                            href={route('admin.events.index')}
                            className="inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900"
                        >
                            Back to admin events
                        </Link>
                    </aside>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
