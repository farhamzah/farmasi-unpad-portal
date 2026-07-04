import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import ApplicationLogo from '@/Components/ApplicationLogo';
import { Head, Link } from '@inertiajs/react';

const masterDataLabels = {
    roles: 'Roles',
    departments: 'Departments',
    studyPrograms: 'Study programs',
    lecturers: 'Lecturers',
    students: 'Students',
    events: 'Events',
    registrations: 'Registrations',
};

const reportLabels = {
    totalEvents: 'Total events',
    publishedEvents: 'Published events',
    registrationsPendingSupervisor: 'Pending supervisor',
    registrationsPendingDepartmentHead: 'Pending kadep',
    attendanceNeedsReview: 'Attendance review',
    guidanceSubmitted: 'Guidance submitted',
    guidanceRevisionRequested: 'Guidance revisions',
};

const accents = [
    'bg-emerald-700',
    'bg-cyan-700',
    'bg-amber-600',
    'bg-violet-700',
    'bg-rose-700',
    'bg-blue-700',
    'bg-orange-600',
];

export default function Dashboard({
    auth,
    masterData = {},
    userRoles = [],
    manageableDepartmentIds = [],
    reportSummary = null,
    workflowLinks = [],
}) {
    const primaryRole = userRoles[0]?.name ?? 'No role assigned';

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                    <p className="text-sm font-medium text-emerald-700">
                        Portal Seminar & Bimbingan Farmasi Unpad
                    </p>
                    <h2 className="mt-1 text-2xl font-semibold leading-tight text-slate-900">
                        Dashboard
                    </h2>
                    </div>
                    <p className="text-sm font-medium text-slate-500">
                        Signed in as {auth.user.name}
                    </p>
                </div>
            }
        >
            <Head title="Dashboard" />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <section className="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        <div className="grid gap-0 lg:grid-cols-[1.4fr_0.8fr]">
                            <div className="p-6 sm:p-8">
                                <div className="flex flex-col gap-5 sm:flex-row sm:items-center">
                                    <ApplicationLogo className="h-20 w-20 rounded-full bg-white object-contain shadow-sm ring-1 ring-slate-200" />
                                    <div>
                                        <p className="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-700">
                                            Academic operations cockpit
                                        </p>
                                        <h3 className="mt-2 text-2xl font-semibold text-slate-950 sm:text-3xl">
                                            Selamat datang, {auth.user.name}
                                        </h3>
                                        <p className="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                                            Pantau seminar, approval, presensi, flyer, logbook, dan laporan operasional dari satu dashboard sesuai role aktif.
                                        </p>
                                    </div>
                                </div>

                                <div className="mt-6 flex flex-wrap gap-2">
                                    {userRoles.map((role) => (
                                        <span
                                            key={role.code}
                                            className="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-100"
                                        >
                                            {role.name}
                                        </span>
                                    ))}
                                    {userRoles.length === 0 && (
                                        <span className="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            No role assigned
                                        </span>
                                    )}
                                </div>
                            </div>

                            <div className="border-t border-slate-200 bg-slate-950 p-6 text-white lg:border-l lg:border-t-0 sm:p-8">
                                <p className="text-sm font-medium text-slate-300">
                                    Current role
                                </p>
                                <p className="mt-2 text-xl font-semibold">
                                    {primaryRole}
                                </p>
                                <div className="mt-6 grid grid-cols-2 gap-3">
                                    <div className="rounded-lg border border-white/10 bg-white/5 p-4">
                                        <p className="text-2xl font-semibold">
                                            {manageableDepartmentIds.length}
                                        </p>
                                        <p className="mt-1 text-xs font-medium uppercase tracking-[0.12em] text-slate-300">
                                            Dept scope
                                        </p>
                                    </div>
                                    <div className="rounded-lg border border-white/10 bg-white/5 p-4">
                                        <p className="text-2xl font-semibold">
                                            {workflowLinks.length}
                                        </p>
                                        <p className="mt-1 text-xs font-medium uppercase tracking-[0.12em] text-slate-300">
                                            Workflows
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {Object.entries(masterDataLabels).map(([key, label], index) => (
                            <div
                                key={key}
                                className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"
                            >
                                <div className={`h-1.5 w-10 rounded ${accents[index % accents.length]}`} />
                                <p className="mt-4 text-3xl font-semibold text-slate-950">
                                    {masterData[key] ?? 0}
                                </p>
                                <h4 className="mt-1 text-sm font-medium text-slate-600">
                                    {label}
                                </h4>
                            </div>
                        ))}
                    </div>

                    {reportSummary && (
                        <section className="mt-6 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p className="text-base font-semibold text-slate-950">
                                        Operational recap
                                    </p>
                                    <p className="mt-1 text-sm text-slate-600">
                                        Snapshot laporan sesuai scope departemen akun ini.
                                    </p>
                                </div>
                                <Link
                                    href={route('admin.reports.index')}
                                    className="inline-flex justify-center rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                                >
                                    Open reports
                                </Link>
                            </div>

                            <div className="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                {Object.entries(reportLabels).map(([key, label], index) => (
                                    <div
                                        key={key}
                                        className="rounded-md border border-slate-200 px-4 py-3"
                                    >
                                        <div className={`h-1 w-8 rounded ${accents[(index + 1) % accents.length]}`} />
                                        <p className="mt-3 text-2xl font-semibold text-slate-950">
                                            {reportSummary[key] ?? 0}
                                        </p>
                                        <p className="mt-1 text-sm font-medium text-slate-600">
                                            {label}
                                        </p>
                                    </div>
                                ))}
                            </div>
                        </section>
                    )}

                    <div className="mt-6 grid gap-4 lg:grid-cols-[0.8fr_1.4fr]">
                        <div className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h4 className="text-base font-semibold text-slate-950">
                                Department scope
                            </h4>
                            <p className="mt-2 text-sm leading-6 text-slate-600">
                                Account ini dapat mengelola{' '}
                                <span className="font-semibold text-slate-900">
                                    {manageableDepartmentIds.length}
                                </span>{' '}
                                scope departemen aktif.
                            </p>
                        </div>

                        <div className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h4 className="text-base font-semibold text-slate-950">
                                Workflow shortcuts
                            </h4>
                            <div className="mt-4 grid gap-3 sm:grid-cols-2">
                                {workflowLinks.map((link) => (
                                    <Link
                                        key={link.routeName}
                                        href={route(link.routeName)}
                                        className="rounded-md border border-slate-200 px-4 py-4 text-sm transition hover:border-emerald-200 hover:bg-emerald-50"
                                    >
                                        <span className="block font-semibold text-slate-800">
                                            {link.label}
                                        </span>
                                        <span className="mt-1 block leading-5 text-slate-600">
                                            {link.description}
                                        </span>
                                    </Link>
                                ))}
                                {workflowLinks.length === 0 && (
                                    <div className="rounded-md border border-slate-200 px-3 py-3 text-sm text-slate-600">
                                        No workflow links are available for this account yet.
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
