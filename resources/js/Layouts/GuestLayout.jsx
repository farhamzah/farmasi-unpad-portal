import ApplicationLogo from '@/Components/ApplicationLogo';
import { Link } from '@inertiajs/react';

export default function GuestLayout({ children }) {
    return (
        <div className="min-h-screen bg-slate-100">
            <div className="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
                <section className="hidden bg-slate-950 px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between">
                    <Link href="/" className="flex items-center gap-4">
                        <ApplicationLogo className="h-16 w-16 rounded-full bg-white object-contain p-1.5" />
                        <div>
                            <p className="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-300">
                                Farmasi Unpad
                            </p>
                            <p className="mt-1 text-xl font-semibold">
                                Portal Seminar & Bimbingan
                            </p>
                        </div>
                    </Link>

                    <div className="max-w-xl">
                        <p className="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-300">
                            Internal academic operations
                        </p>
                        <h1 className="mt-4 text-4xl font-semibold leading-tight">
                            Satu pintu untuk seminar, presensi, laporan, dan logbook bimbingan.
                        </h1>
                        <p className="mt-5 text-base leading-7 text-slate-300">
                            Akses lokal untuk sivitas Fakultas Farmasi dengan alur persetujuan dan rekap operasional yang terkontrol.
                        </p>
                    </div>

                    <div className="grid grid-cols-3 gap-3 text-sm text-slate-300">
                        <div className="rounded-lg border border-white/10 bg-white/5 p-4">
                            Seminar
                        </div>
                        <div className="rounded-lg border border-white/10 bg-white/5 p-4">
                            Attendance
                        </div>
                        <div className="rounded-lg border border-white/10 bg-white/5 p-4">
                            Logbook
                        </div>
                    </div>
                </section>

                <main className="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
                    <div className="w-full max-w-md">
                        <div className="mb-8 text-center lg:hidden">
                            <Link href="/" className="inline-flex flex-col items-center">
                                <ApplicationLogo className="h-20 w-20 rounded-full bg-white object-contain p-1.5 shadow-sm" />
                                <span className="mt-3 text-sm font-semibold text-emerald-700">
                                    Portal Seminar & Bimbingan Farmasi Unpad
                                </span>
                            </Link>
                        </div>

                        <div className="overflow-hidden rounded-lg border border-slate-200 bg-white px-6 py-6 shadow-xl shadow-slate-200/70 sm:px-8">
                            {children}
                        </div>
                    </div>
                </main>
            </div>
        </div>
    );
}
