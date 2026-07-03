import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';
import { useState } from 'react';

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
    if (['open', 'checked_in', 'checked_out', 'valid', 'manual_valid'].includes(status)) {
        return 'bg-emerald-100 text-emerald-800';
    }

    if (['needs_review', 'draft'].includes(status)) {
        return 'bg-amber-100 text-amber-900';
    }

    return 'bg-slate-100 text-slate-700';
};

export default function Attendance({ event, session = null, record = null }) {
    const [locationMessage, setLocationMessage] = useState('');
    const { data, setData, post, processing, errors } = useForm({
        token: '',
        latitude: '',
        longitude: '',
    });

    const captureLocation = () => {
        setLocationMessage('');

        if (!('geolocation' in navigator)) {
            setLocationMessage('Browser does not support location capture.');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                setData({
                    ...data,
                    latitude: position.coords.latitude.toFixed(7),
                    longitude: position.coords.longitude.toFixed(7),
                });
                setLocationMessage('Location captured.');
            },
            () => setLocationMessage('Location capture was denied or unavailable.'),
            { enableHighAccuracy: true, timeout: 8000 },
        );
    };

    const checkIn = (e) => {
        e.preventDefault();
        post(route('attendance-sessions.check-in', session.id));
    };

    const checkOut = () => {
        post(route('attendance-sessions.check-out', session.id), { preserveScroll: true });
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold text-slate-900">Event attendance</h2>}
        >
            <Head title={`Attendance - ${event.title}`} />

            <div className="py-8">
                <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                    <section className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <p className="text-sm font-semibold text-emerald-700">{event.department}</p>
                        <div className="mt-2 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h3 className="text-2xl font-semibold text-slate-950">{event.title}</h3>
                                <p className="mt-2 text-sm text-slate-600">
                                    {formatDate(event.starts_at)} | {event.mode} | {event.location || '-'}
                                </p>
                            </div>
                            <span className={`w-fit rounded-full px-3 py-1 text-xs font-semibold ${statusClass(session?.status || 'closed')}`}>
                                {session?.status || 'no session'}
                            </span>
                        </div>
                    </section>

                    {!session && (
                        <section className="mt-6 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h3 className="text-base font-semibold text-slate-950">Attendance is not open yet</h3>
                            <p className="mt-1 text-sm text-slate-600">
                                The admin has not created an attendance session for this event.
                            </p>
                        </section>
                    )}

                    {session && (
                        <section className="mt-6 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h3 className="text-base font-semibold text-slate-950">{session.title}</h3>
                                    <p className="mt-1 text-sm text-slate-600">
                                        Check-in window: {formatWindow(session.opens_at, session.closes_at)}
                                    </p>
                                </div>
                                {record && (
                                    <span className={`w-fit rounded-full px-3 py-1 text-xs font-semibold ${statusClass(record.status)}`}>
                                        {record.status}
                                    </span>
                                )}
                            </div>

                            {record ? (
                                <div className="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                                    <div>
                                        <p className="font-medium text-slate-500">Check in</p>
                                        <p className="mt-1 text-slate-900">{formatDate(record.check_in_at)}</p>
                                    </div>
                                    <div>
                                        <p className="font-medium text-slate-500">Check out</p>
                                        <p className="mt-1 text-slate-900">{formatDate(record.check_out_at)}</p>
                                    </div>
                                    <div>
                                        <p className="font-medium text-slate-500">Location validation</p>
                                        <p className="mt-1 text-slate-900">{record.location_valid === null ? '-' : record.location_valid ? 'Valid' : 'Needs review'}</p>
                                    </div>
                                    <div>
                                        <p className="font-medium text-slate-500">IP validation</p>
                                        <p className="mt-1 text-slate-900">{record.ip_valid === null ? '-' : record.ip_valid ? 'Valid' : 'Needs review'}</p>
                                    </div>
                                    {record.validation_notes && (
                                        <p className="rounded-md bg-amber-50 p-3 text-amber-800 sm:col-span-2">
                                            {record.validation_notes}
                                        </p>
                                    )}
                                </div>
                            ) : (
                                <form onSubmit={checkIn} className="mt-5 space-y-4">
                                    <div>
                                        <InputLabel htmlFor="token" value="Attendance token" />
                                        <TextInput
                                            id="token"
                                                className="mt-1 block w-full min-w-0 sm:max-w-sm"
                                            value={data.token}
                                            onChange={(e) => setData('token', e.target.value)}
                                        />
                                        <InputError message={errors.token || errors.attendance_session || errors.attendance_record} className="mt-2" />
                                    </div>

                                    <div className="grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
                                        <div>
                                            <InputLabel htmlFor="latitude" value="Latitude" />
                                            <TextInput
                                                id="latitude"
                                                className="mt-1 block w-full min-w-0"
                                                value={data.latitude}
                                                onChange={(e) => setData('latitude', e.target.value)}
                                            />
                                        </div>
                                        <div>
                                            <InputLabel htmlFor="longitude" value="Longitude" />
                                            <TextInput
                                                id="longitude"
                                                className="mt-1 block w-full min-w-0"
                                                value={data.longitude}
                                                onChange={(e) => setData('longitude', e.target.value)}
                                            />
                                        </div>
                                        <div className="flex items-end">
                                            <button
                                                type="button"
                                                onClick={captureLocation}
                                                className="w-full rounded-md border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                                            >
                                                Capture location
                                            </button>
                                        </div>
                                    </div>
                                    {locationMessage && <p className="text-sm text-slate-600">{locationMessage}</p>}
                                    <InputError message={errors.latitude || errors.longitude} />

                                    <PrimaryButton disabled={processing}>Check in</PrimaryButton>
                                </form>
                            )}

                            {record && !record.check_out_at && (
                                <div className="mt-5">
                                    <button
                                        type="button"
                                        onClick={checkOut}
                                        disabled={processing}
                                        className="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                                    >
                                        Check out
                                    </button>
                                    <InputError message={errors.attendance_session || errors.attendance_record} className="mt-2" />
                                </div>
                            )}
                        </section>
                    )}

                    <Link href={route('events.show', event.id)} className="mt-5 inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                        Back to event detail
                    </Link>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
