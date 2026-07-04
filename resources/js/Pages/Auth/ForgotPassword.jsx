import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function ForgotPassword({ status }) {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
    });

    const submit = (e) => {
        e.preventDefault();

        post(route('password.email'));
    };

    return (
        <GuestLayout>
            <Head title="Forgot Password" />

            <div className="mb-6">
                <p className="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-700">
                    Password recovery
                </p>
                <h1 className="mt-2 text-2xl font-semibold text-slate-950">
                    Reset password
                </h1>
                <p className="mt-2 text-sm leading-6 text-slate-600">
                    Masukkan email akun lokal. Jika email terdaftar, sistem akan mengirim tautan reset password.
                </p>
            </div>

            {status && (
                <div className="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 ring-1 ring-emerald-100">
                    {status}
                </div>
            )}

            <form onSubmit={submit} className="space-y-5">
                <div>
                    <InputLabel htmlFor="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    name="email"
                    value={data.email}
                        className="mt-1 block w-full border-slate-300 bg-slate-50 px-3 py-2.5 text-slate-950 focus:border-emerald-600 focus:ring-emerald-600"
                    isFocused={true}
                    onChange={(e) => setData('email', e.target.value)}
                />

                <InputError message={errors.email} className="mt-2" />
                </div>

                <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <Link
                        href={route('login')}
                        className="text-sm font-semibold text-slate-600 hover:text-slate-950"
                    >
                        Kembali ke login
                    </Link>

                    <PrimaryButton
                        className="justify-center bg-slate-950 py-3 text-sm tracking-[0.12em] hover:bg-emerald-800 focus:bg-emerald-800 focus:ring-emerald-600"
                        disabled={processing}
                    >
                        Kirim tautan reset
                    </PrimaryButton>
                </div>
            </form>
        </GuestLayout>
    );
}
