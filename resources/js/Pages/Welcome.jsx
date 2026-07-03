import { Head, Link } from '@inertiajs/react';

export default function Welcome({ auth }) {
    return (
        <>
            <Head title="Portal Seminar & Bimbingan Farmasi Unpad" />

            <main className="min-h-screen bg-slate-50 text-slate-900">
                <div className="mx-auto flex min-h-screen w-full max-w-6xl flex-col px-6 py-6 sm:px-8">
                    <header className="flex items-center justify-between gap-4">
                        <Link href="/" className="flex items-center gap-3">
                            <img
                                src="/images/logo_fmunpad.png"
                                alt="Farmasi Unpad"
                                className="h-11 w-11 object-contain"
                            />
                            <span className="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Farmasi Unpad
                            </span>
                        </Link>

                        <nav className="flex items-center gap-2">
                            {auth.user ? (
                                <Link
                                    href={route('dashboard')}
                                    className="rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                                >
                                    Dashboard
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href={route('login')}
                                        className="rounded-md px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-white hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                                    >
                                        Log in
                                    </Link>
                                    <Link
                                        href={route('register')}
                                        className="rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                                    >
                                        Register
                                    </Link>
                                </>
                            )}
                        </nav>
                    </header>

                    <section className="grid flex-1 items-center gap-10 py-12 lg:grid-cols-[1.1fr_0.9fr]">
                        <div>
                            <p className="text-sm font-semibold uppercase tracking-wide text-emerald-700">
                                Portal internal civitas
                            </p>
                            <h1 className="mt-4 max-w-3xl text-4xl font-bold tracking-normal text-slate-950 sm:text-5xl">
                                Portal Seminar & Bimbingan Farmasi Unpad
                            </h1>
                            <p className="mt-6 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">
                                Fondasi V1 untuk login lokal, dashboard
                                civitas, dan pengembangan modul seminar,
                                persetujuan, kehadiran, flyer, serta logbook
                                bimbingan.
                            </p>
                        </div>

                        <div className="flex justify-center lg:justify-end">
                            <div className="flex aspect-square w-full max-w-sm items-center justify-center rounded-lg border border-slate-200 bg-white p-8 shadow-sm sm:max-w-md">
                                <img
                                    src="/images/logo_fmunpad.png"
                                    alt="Logo Farmasi Unpad"
                                    className="h-full w-full object-contain"
                                />
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </>
    );
}
