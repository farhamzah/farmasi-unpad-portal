import EmptyState from '@/Components/EmptyState';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PageHeader from '@/Components/PageHeader';
import PrimaryButton from '@/Components/PrimaryButton';
import SectionCard from '@/Components/SectionCard';
import StatusBadge from '@/Components/StatusBadge';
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
        return 'Tidak ada jendela waktu';
    }

    return `${formatDate(opensAt)} - ${formatDate(closesAt)}`;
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
            setLocationMessage('Browser tidak mendukung pengambilan lokasi.');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                setData({
                    ...data,
                    latitude: position.coords.latitude.toFixed(7),
                    longitude: position.coords.longitude.toFixed(7),
                });
                setLocationMessage('Lokasi berhasil diambil.');
            },
            () => setLocationMessage('Izin lokasi ditolak atau lokasi tidak tersedia. Jika event mewajibkan lokasi, presensi bisa masuk status perlu review.'),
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
            header={
                <PageHeader
                    eyebrow="Presensi peserta"
                    title="Check-in Event"
                    description={event.title}
                    actions={
                        <Link href={route('events.show', event.id)} className="inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Detail Event
                        </Link>
                    }
                    meta={
                        <div className="flex flex-wrap gap-2">
                            <StatusBadge value={event.mode} />
                            <StatusBadge value={session?.status || 'no session'} />
                        </div>
                    }
                />
            }
        >
            <Head title={`Attendance - ${event.title}`} />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <SectionCard title="Ringkasan Event" description="Gunakan halaman ini hanya untuk presensi pribadi Anda.">
                        <p className="text-sm font-semibold text-emerald-700">{event.department}</p>
                        <div className="mt-2 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h3 className="text-2xl font-semibold text-slate-950">{event.title}</h3>
                                <p className="mt-2 text-sm text-slate-600">
                                    {formatDate(event.starts_at)} | {event.mode} | {event.location || '-'}
                                </p>
                            </div>
                            <StatusBadge value={session?.status || 'no session'} />
                        </div>
                    </SectionCard>

                    {!session && (
                        <EmptyState
                            title="Sesi presensi belum tersedia"
                            description="Admin belum membuat atau membuka sesi presensi untuk event ini. Cek kembali saat event berlangsung."
                        />
                    )}

                    {session && (
                        <SectionCard title={session.title} description={`Jendela check-in: ${formatWindow(session.opens_at, session.closes_at)}`}>
                            <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p className="text-sm leading-6 text-slate-600">
                                        Masukkan token yang diberikan panitia. Jika validasi lokasi aktif, izinkan browser mengambil lokasi sebelum check-in.
                                    </p>
                                </div>
                                {record && (
                                    <StatusBadge value={record.status} />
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
                                        <p className="font-medium text-slate-500">Validasi lokasi</p>
                                        <p className="mt-1 text-slate-900">{record.location_valid === null ? '-' : record.location_valid ? 'Valid' : 'Perlu review'}</p>
                                    </div>
                                    <div>
                                        <p className="font-medium text-slate-500">Validasi IP</p>
                                        <p className="mt-1 text-slate-900">{record.ip_valid === null ? '-' : record.ip_valid ? 'Valid' : 'Perlu review'}</p>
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
                                        <InputLabel htmlFor="token" value="Token presensi" />
                                        <TextInput
                                            id="token"
                                            className="mt-1 block w-full min-w-0 sm:max-w-sm"
                                            value={data.token}
                                            onChange={(e) => setData('token', e.target.value)}
                                        />
                                        <p className="mt-2 text-xs leading-5 text-slate-500">
                                            Token bisa berubah jika admin melakukan rotate. Gunakan token terbaru dari panitia.
                                        </p>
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
                                                Ambil Lokasi
                                            </button>
                                        </div>
                                    </div>
                                    {locationMessage && <p className="text-sm text-slate-600">{locationMessage}</p>}
                                    <InputError message={errors.latitude || errors.longitude} />

                                    <PrimaryButton disabled={processing}>{processing ? 'Memproses...' : 'Check in'}</PrimaryButton>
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
                        </SectionCard>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
