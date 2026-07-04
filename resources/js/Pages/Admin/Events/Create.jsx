import Checkbox from '@/Components/Checkbox';
import PageHeader from '@/Components/PageHeader';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import SectionCard from '@/Components/SectionCard';
import TextInput from '@/Components/TextInput';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';

export default function Create({ departments = [], eventTypes = [], scheduleTypes = [], modes = [] }) {
    const { data, setData, post, processing, errors } = useForm({
        department_id: departments[0]?.id ?? '',
        title: '',
        description: '',
        event_type: eventTypes[0] ?? 'weekly_seminar',
        schedule_type: scheduleTypes[0] ?? 'weekly',
        mode: modes[0] ?? 'offline',
        location: '',
        zoom_link: '',
        starts_at: '',
        ends_at: '',
        registration_opens_at: '',
        registration_closes_at: '',
        presenter_quota: '',
        participant_quota: '',
        open_registration: true,
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('admin.events.store'));
    };

    const hasDepartments = departments.length > 0;

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Event baru"
                    title="Buat event seminar"
                    description="Isi informasi dasar, jadwal, mode pelaksanaan, dan pengaturan registrasi."
                />
            }
        >
            <Head title="Create event" />

            <div className="bg-slate-100 py-8">
                <form onSubmit={submit} className="mx-auto max-w-4xl space-y-5 px-4 sm:px-6 lg:px-8">
                    {!hasDepartments && (
                        <div className="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                            No active department scope is assigned to this account.
                            Ask a super admin to assign a department before creating events.
                        </div>
                    )}
                    <SectionCard
                        title="Informasi event"
                        description="Gunakan data dummy untuk staging/pilot. Zoom link hanya tampil untuk user yang sudah login."
                    >
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="sm:col-span-2">
                                <InputLabel htmlFor="title" value="Judul event" />
                                <TextInput id="title" className="mt-1 block w-full" value={data.title} onChange={(e) => setData('title', e.target.value)} />
                                <InputError message={errors.title} className="mt-2" />
                            </div>
                            <div>
                                <InputLabel htmlFor="department_id" value="Departemen" />
                                <select id="department_id" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.department_id} onChange={(e) => setData('department_id', e.target.value)}>
                                    {departments.map((department) => (
                                        <option key={department.id} value={department.id}>{department.name}</option>
                                    ))}
                                </select>
                                <InputError message={errors.department_id} className="mt-2" />
                            </div>
                            <div>
                                <InputLabel htmlFor="mode" value="Mode" />
                                <select id="mode" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.mode} onChange={(e) => setData('mode', e.target.value)}>
                                    {modes.map((mode) => <option key={mode} value={mode}>{mode}</option>)}
                                </select>
                            </div>
                            <div>
                                <InputLabel htmlFor="event_type" value="Event type" />
                                <select id="event_type" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.event_type} onChange={(e) => setData('event_type', e.target.value)}>
                                    {eventTypes.map((type) => <option key={type} value={type}>{type}</option>)}
                                </select>
                            </div>
                            <div>
                                <InputLabel htmlFor="schedule_type" value="Schedule type" />
                                <select id="schedule_type" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" value={data.schedule_type} onChange={(e) => setData('schedule_type', e.target.value)}>
                                    {scheduleTypes.map((type) => <option key={type} value={type}>{type}</option>)}
                                </select>
                            </div>
                            <div>
                                <InputLabel htmlFor="location" value="Lokasi" />
                                <TextInput id="location" className="mt-1 block w-full" value={data.location} onChange={(e) => setData('location', e.target.value)} />
                            </div>
                            <div>
                                <InputLabel htmlFor="zoom_link" value="Zoom link" />
                                <TextInput id="zoom_link" className="mt-1 block w-full" value={data.zoom_link} onChange={(e) => setData('zoom_link', e.target.value)} />
                                <InputError message={errors.zoom_link} className="mt-2" />
                            </div>
                            <div>
                                <InputLabel htmlFor="registration_opens_at" value="Registrasi dibuka" />
                                <TextInput id="registration_opens_at" type="datetime-local" className="mt-1 block w-full" value={data.registration_opens_at} onChange={(e) => setData('registration_opens_at', e.target.value)} />
                            </div>
                            <div>
                                <InputLabel htmlFor="registration_closes_at" value="Registrasi ditutup" />
                                <TextInput id="registration_closes_at" type="datetime-local" className="mt-1 block w-full" value={data.registration_closes_at} onChange={(e) => setData('registration_closes_at', e.target.value)} />
                            </div>
                            <label className="flex items-center gap-2 text-sm text-slate-700">
                                <Checkbox checked={data.open_registration} onChange={(e) => setData('open_registration', e.target.checked)} />
                                Buka registrasi langsung
                            </label>
                        </div>
                    </SectionCard>

                    <div className="flex justify-end">
                        <PrimaryButton disabled={processing || !hasDepartments}>Create event</PrimaryButton>
                    </div>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
