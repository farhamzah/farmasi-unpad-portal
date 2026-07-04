import ApplicationLogo from '@/Components/ApplicationLogo';
import ModuleCard from '@/Components/ModuleCard';
import PageHeader from '@/Components/PageHeader';
import SectionCard from '@/Components/SectionCard';
import StatCard from '@/Components/StatCard';
import StatusBadge from '@/Components/StatusBadge';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

const masterDataLabels = {
    roles: 'Roles',
    departments: 'Departemen',
    studyPrograms: 'Program studi',
    lecturers: 'Dosen',
    students: 'Mahasiswa',
    events: 'Events',
    registrations: 'Registrasi',
};

const reportLabels = {
    totalEvents: 'Total events',
    publishedEvents: 'Published',
    registrationsPendingSupervisor: 'Review pembimbing',
    registrationsPendingDepartmentHead: 'Review kadep',
    attendanceNeedsReview: 'Presensi review',
    guidanceSubmitted: 'Logbook submitted',
    guidanceRevisionRequested: 'Revisi logbook',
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

const moduleDefinitions = [
    {
        key: 'events',
        title: 'Seminar & Event',
        description: 'Kelola publikasi event, jadwal seminar, pendaftaran, dan approval terkait.',
        routes: ['admin.events.index', 'events.index', 'approvals.supervisor.index', 'approvals.department-head.index'],
        badge: 'Workflow utama',
    },
    {
        key: 'flyer',
        title: 'Flyer',
        description: 'Generate flyer fakultas dari data event dan template yang tersedia.',
        routes: ['admin.flyer-templates.index', 'admin.events.index'],
        badge: 'Publikasi',
    },
    {
        key: 'attendance',
        title: 'Attendance',
        description: 'Buka sesi presensi, kelola token, dan review record yang perlu validasi.',
        routes: ['admin.events.index', 'events.index'],
        badge: 'Validasi',
    },
    {
        key: 'zoom',
        title: 'Zoom Report',
        description: 'Upload CSV Zoom, cek durasi, manual match, dan status kehadiran online.',
        routes: ['admin.events.index'],
        badge: 'Online/hybrid',
    },
    {
        key: 'guidance',
        title: 'Guidance Logbook',
        description: 'Catat, review, dan pantau logbook bimbingan S1/S2/S3 sesuai role.',
        routes: ['guidance-logs.index', 'supervisor.guidance-logs.index', 'admin.guidance-logs.index'],
        badge: 'Bimbingan',
    },
    {
        key: 'reports',
        title: 'Reports',
        description: 'Lihat rekap operasional dan export CSV sesuai scope departemen.',
        routes: ['admin.reports.index'],
        badge: 'Rekap',
    },
];

function routeFromWorkflow(workflowLinks, routeNames) {
    return workflowLinks.find((link) => routeNames.includes(link.routeName));
}

function roleNames(userRoles) {
    return userRoles.map((role) => role.name).join(', ') || 'Belum ada role';
}

export default function Dashboard({
    auth,
    masterData = {},
    userRoles = [],
    manageableDepartmentIds = [],
    reportSummary = null,
    workflowLinks = [],
}) {
    const primaryRole = userRoles[0]?.name ?? 'Portal User';
    const modules = moduleDefinitions
        .map((module) => ({
            ...module,
            workflow: routeFromWorkflow(workflowLinks, module.routes),
        }))
        .filter((module) => module.workflow);

    return (
        <AuthenticatedLayout
            header={
                <PageHeader
                    eyebrow="Dashboard operasional"
                    title="Cockpit Portal Farmasi"
                    description="Ringkasan role-aware untuk seminar, flyer, presensi, Zoom report, logbook bimbingan, dan laporan."
                    meta={
                        <div className="flex flex-wrap gap-2">
                            {userRoles.map((role) => (
                                <StatusBadge key={role.code} tone="bg-emerald-50 text-emerald-800 ring-emerald-200">
                                    {role.name}
                                </StatusBadge>
                            ))}
                        </div>
                    }
                />
            }
        >
            <Head title="Dashboard" />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <section className="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm shadow-slate-200/60">
                        <div className="grid lg:grid-cols-[1.45fr_0.75fr]">
                            <div className="p-6 sm:p-8">
                                <div className="flex flex-col gap-5 sm:flex-row sm:items-center">
                                    <ApplicationLogo className="h-20 w-20 rounded-lg bg-white object-contain ring-1 ring-slate-200" />
                                    <div>
                                        <p className="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">
                                            Portal Seminar & Bimbingan Farmasi Unpad
                                        </p>
                                        <h2 className="mt-2 text-3xl font-semibold tracking-normal text-slate-950">
                                            Selamat datang, {auth.user.name}
                                        </h2>
                                        <p className="mt-3 max-w-3xl text-sm leading-6 text-slate-600">
                                            Workspace ini menampilkan pintasan dan rekap yang relevan untuk role Anda: {roleNames(userRoles)}.
                                        </p>
                                    </div>
                                </div>

                                <div className="mt-6 flex flex-wrap gap-3">
                                    {workflowLinks.slice(0, 3).map((link) => (
                                        <Link
                                            key={link.routeName}
                                            href={route(link.routeName)}
                                            className="inline-flex rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                                        >
                                            {link.label}
                                        </Link>
                                    ))}
                                </div>
                            </div>

                            <div className="border-t border-slate-200 bg-slate-950 p-6 text-white lg:border-l lg:border-t-0 sm:p-8">
                                <p className="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-300">
                                    Mode kerja
                                </p>
                                <p className="mt-3 text-2xl font-semibold">
                                    {primaryRole}
                                </p>
                                <div className="mt-6 grid grid-cols-2 gap-3">
                                    <div className="rounded-lg border border-white/10 bg-white/5 p-4">
                                        <p className="text-3xl font-semibold">
                                            {manageableDepartmentIds.length}
                                        </p>
                                        <p className="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-slate-300">
                                            Dept scope
                                        </p>
                                    </div>
                                    <div className="rounded-lg border border-white/10 bg-white/5 p-4">
                                        <p className="text-3xl font-semibold">
                                            {workflowLinks.length}
                                        </p>
                                        <p className="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-slate-300">
                                            Akses workflow
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {Object.entries(masterDataLabels).map(([key, label], index) => (
                            <StatCard
                                key={key}
                                label={label}
                                value={masterData[key] ?? 0}
                                accent={accents[index % accents.length]}
                            />
                        ))}
                    </section>

                    <SectionCard
                        title="Modul kerja"
                        description="Pintasan disaring sesuai role, sehingga setiap kartu mengarah ke halaman yang bisa Anda akses."
                    >
                        <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                            {modules.map((module) => (
                                <ModuleCard
                                    key={module.key}
                                    title={module.title}
                                    description={module.description}
                                    href={route(module.workflow.routeName)}
                                    badge={module.badge}
                                    action={module.workflow.label}
                                />
                            ))}
                        </div>
                    </SectionCard>

                    {reportSummary && (
                        <SectionCard
                            title="Rekap operasional"
                            description="Snapshot terkini sesuai scope departemen akun ini."
                            actions={
                                <Link
                                    href={route('admin.reports.index')}
                                    className="inline-flex justify-center rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800"
                                >
                                    Buka reports
                                </Link>
                            }
                        >
                            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                {Object.entries(reportLabels).map(([key, label], index) => (
                                    <StatCard
                                        key={key}
                                        label={label}
                                        value={reportSummary[key] ?? 0}
                                        accent={accents[(index + 1) % accents.length]}
                                    />
                                ))}
                            </div>
                        </SectionCard>
                    )}

                    <SectionCard
                        title="Workflow tersedia"
                        description="Gunakan daftar ini untuk akses langsung ke workflow yang diberikan oleh role Anda."
                    >
                        <div className="grid gap-3 md:grid-cols-2">
                            {workflowLinks.map((link) => (
                                <Link
                                    key={link.routeName}
                                    href={route(link.routeName)}
                                    className="rounded-md border border-slate-200 bg-white px-4 py-4 text-sm transition hover:border-emerald-200 hover:bg-emerald-50"
                                >
                                    <span className="block font-semibold text-slate-900">
                                        {link.label}
                                    </span>
                                    <span className="mt-1 block leading-6 text-slate-600">
                                        {link.description}
                                    </span>
                                </Link>
                            ))}
                        </div>
                    </SectionCard>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
