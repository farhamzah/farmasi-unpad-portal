import ApplicationLogo from '@/Components/ApplicationLogo';
import { Head, Link } from '@inertiajs/react';

export default function Welcome({ auth }) {
    return (
        <>
            <Head title="Portal Seminar & Bimbingan Farmasi Unpad" />

            <main className="min-h-screen bg-slate-50 text-slate-900">
                <div className="mx-auto flex min-h-screen w-full max-w-6xl flex-col px-6 py-6 sm:px-8">
                    <header className="flex items-center justify-between gap-4">
                        <Link href="/" className="flex items-center gap-3">
                            <ApplicationLogo className="h-10 w-10 text-emerald-700" />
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

                        <div className="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="aspect-[4/3] rounded-md bg-gradient-to-br from-emerald-100 via-white to-sky-100 p-5">
                                <div className="flex h-full flex-col justify-between rounded-md border border-white/70 bg-white/75 p-5 shadow-sm">
                                    <div>
                                        <div className="h-2 w-24 rounded bg-emerald-700" />
                                        <div className="mt-5 space-y-3">
                                            <div className="h-3 w-11/12 rounded bg-slate-300" />
                                            <div className="h-3 w-8/12 rounded bg-slate-200" />
                                            <div className="h-3 w-10/12 rounded bg-slate-200" />
                                        </div>
                                    </div>
                                    <div className="grid grid-cols-3 gap-3">
                                        <div className="h-16 rounded border border-emerald-100 bg-emerald-50" />
                                        <div className="h-16 rounded border border-sky-100 bg-sky-50" />
                                        <div className="h-16 rounded border border-amber-100 bg-amber-50" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </>
    );
}
