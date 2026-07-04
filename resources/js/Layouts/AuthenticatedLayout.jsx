import ApplicationLogo from '@/Components/ApplicationLogo';
import Dropdown from '@/Components/Dropdown';
import { Link, usePage } from '@inertiajs/react';
import { useMemo, useState } from 'react';

const roleLabels = {
    super_admin_fakultas: 'Super Admin',
    admin_departemen: 'Admin Departemen',
    kepala_departemen: 'Kepala Departemen',
    pembimbing: 'Pembimbing',
    mahasiswa: 'Mahasiswa',
    sivitas_viewer: 'Sivitas Viewer',
};

const baseGroups = [
    {
        label: 'Portal',
        items: [
            {
                label: 'Dashboard',
                routeName: 'dashboard',
                match: ['dashboard'],
                roles: 'all',
            },
            {
                label: 'Seminar Terpublikasi',
                routeName: 'events.index',
                match: ['events.*'],
                roles: 'all',
            },
        ],
    },
    {
        label: 'Operasional Seminar',
        items: [
            {
                label: 'Kelola Event',
                routeName: 'admin.events.index',
                match: ['admin.events.*'],
                roles: ['super_admin_fakultas', 'admin_departemen'],
            },
            {
                label: 'Template Flyer',
                routeName: 'admin.flyer-templates.index',
                match: ['admin.flyer-templates.*'],
                roles: ['super_admin_fakultas'],
            },
            {
                label: 'Approval Pembimbing',
                routeName: 'approvals.supervisor.index',
                match: ['approvals.supervisor.*'],
                roles: ['pembimbing'],
            },
            {
                label: 'Approval Kadep',
                routeName: 'approvals.department-head.index',
                match: ['approvals.department-head.*'],
                roles: ['kepala_departemen'],
            },
        ],
    },
    {
        label: 'Presensi & Rekap',
        items: [
            {
                label: 'Presensi',
                routeName: 'admin.events.index',
                match: ['admin.events.attendance.*', 'admin.attendance-*'],
                roles: ['super_admin_fakultas', 'admin_departemen'],
            },
            {
                label: 'Laporan Zoom',
                routeName: 'admin.events.index',
                match: ['admin.events.zoom-report.*', 'admin.zoom-report-rows.*'],
                roles: ['super_admin_fakultas', 'admin_departemen'],
            },
            {
                label: 'Laporan',
                routeName: 'admin.reports.index',
                match: ['admin.reports.*'],
                roles: ['super_admin_fakultas', 'admin_departemen', 'kepala_departemen'],
            },
        ],
    },
    {
        label: 'Bimbingan',
        items: [
            {
                label: 'Logbook Saya',
                routeName: 'guidance-logs.index',
                match: ['guidance-logs.*'],
                roles: ['mahasiswa'],
            },
            {
                label: 'Review Logbook',
                routeName: 'supervisor.guidance-logs.index',
                match: ['supervisor.guidance-logs.*'],
                roles: ['pembimbing'],
            },
            {
                label: 'Rekap Logbook',
                routeName: 'admin.guidance-logs.index',
                match: ['admin.guidance-logs.*'],
                roles: ['super_admin_fakultas', 'admin_departemen', 'kepala_departemen'],
            },
        ],
    },
];

function userRoleCodes(user) {
    return (user?.roles ?? []).map((role) => role.code);
}

function hasRole(roles, allowed) {
    if (allowed === 'all') {
        return true;
    }

    return allowed.some((role) => roles.includes(role));
}

function visibleGroups(roles) {
    return baseGroups
        .map((group) => ({
            ...group,
            items: group.items.filter((item) => hasRole(roles, item.roles)),
        }))
        .filter((group) => group.items.length > 0);
}

function isActive(item) {
    return item.match.some((pattern) => route().current(pattern));
}

function NavigationGroups({ groups, onNavigate }) {
    return (
        <div className="space-y-6">
            {groups.map((group) => (
                <div key={group.label}>
                    <p className="px-3 text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">
                        {group.label}
                    </p>
                    <div className="mt-2 space-y-1">
                        {group.items.map((item) => {
                            const active = isActive(item);

                            return (
                                <Link
                                    key={`${group.label}-${item.label}`}
                                    href={route(item.routeName)}
                                    onClick={onNavigate}
                                    className={`flex items-center justify-between rounded-md px-3 py-2.5 text-sm font-semibold transition ${
                                        active
                                            ? 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-100'
                                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950'
                                    }`}
                                >
                                    <span>{item.label}</span>
                                    {active && (
                                        <span className="h-2 w-2 rounded-full bg-emerald-600" />
                                    )}
                                </Link>
                            );
                        })}
                    </div>
                </div>
            ))}
        </div>
    );
}

function UserDropdown({ user }) {
    return (
        <Dropdown>
            <Dropdown.Trigger>
                <span className="inline-flex rounded-md">
                    <button
                        type="button"
                        className="inline-flex items-center gap-3 rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:text-slate-950 focus:outline-none"
                    >
                        <span className="flex h-8 w-8 items-center justify-center rounded-full bg-slate-950 text-xs font-semibold text-white">
                            {user.name?.slice(0, 2).toUpperCase()}
                        </span>
                        <span className="hidden max-w-[12rem] truncate sm:block">
                            {user.name}
                        </span>
                        <svg
                            className="h-4 w-4 text-slate-400"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                        >
                            <path
                                fillRule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clipRule="evenodd"
                            />
                        </svg>
                    </button>
                </span>
            </Dropdown.Trigger>

            <Dropdown.Content>
                <Dropdown.Link href={route('profile.edit')}>
                    Profile
                </Dropdown.Link>
                <Dropdown.Link href={route('logout')} method="post" as="button">
                    Log Out
                </Dropdown.Link>
            </Dropdown.Content>
        </Dropdown>
    );
}

export default function AuthenticatedLayout({ header, children }) {
    const user = usePage().props.auth.user;
    const roles = userRoleCodes(user);
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const groups = useMemo(() => visibleGroups(roles), [roles]);
    const primaryRole = roleLabels[roles[0]] ?? 'Portal User';

    return (
        <div className="min-h-screen bg-slate-100">
            {sidebarOpen && (
                <div className="fixed inset-0 z-40 lg:hidden">
                    <button
                        type="button"
                        className="absolute inset-0 bg-slate-950/40"
                        onClick={() => setSidebarOpen(false)}
                        aria-label="Close navigation"
                    />
                    <aside className="relative flex h-full w-80 max-w-[86vw] flex-col border-r border-slate-200 bg-white shadow-xl">
                        <SidebarContent
                            groups={groups}
                            user={user}
                            primaryRole={primaryRole}
                            onNavigate={() => setSidebarOpen(false)}
                        />
                    </aside>
                </div>
            )}

            <aside className="fixed inset-y-0 left-0 z-30 hidden w-72 border-r border-slate-200 bg-white lg:flex lg:flex-col">
                <SidebarContent groups={groups} user={user} primaryRole={primaryRole} />
            </aside>

            <div className="lg:pl-72">
                <header className="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
                    <div className="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                        <button
                            type="button"
                            onClick={() => setSidebarOpen(true)}
                            className="inline-flex h-10 w-10 items-center justify-center rounded-md border border-slate-200 text-slate-700 lg:hidden"
                            aria-label="Open navigation"
                        >
                            <svg
                                className="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth="2"
                            >
                                <path d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div className="min-w-0">
                            <p className="truncate text-sm font-semibold text-slate-950">
                                Portal Seminar & Bimbingan Farmasi Unpad
                            </p>
                            <p className="hidden text-xs text-slate-500 sm:block">
                                Academic operations workspace
                            </p>
                        </div>

                        <UserDropdown user={user} />
                    </div>
                </header>

                {header && (
                    <section className="border-b border-slate-200 bg-white">
                        <div className="px-4 py-6 sm:px-6 lg:px-8">
                            {header}
                        </div>
                    </section>
                )}

                <main>{children}</main>
            </div>
        </div>
    );
}

function SidebarContent({ groups, user, primaryRole, onNavigate }) {
    return (
        <>
            <div className="border-b border-slate-200 px-5 py-5">
                <Link href="/" className="flex items-center gap-3">
                    <ApplicationLogo className="h-12 w-12 rounded-md bg-white object-contain ring-1 ring-slate-200" />
                    <div className="min-w-0">
                        <p className="text-sm font-semibold text-slate-950">
                            Farmasi Unpad
                        </p>
                        <p className="text-xs leading-5 text-slate-500">
                            Portal Akademik Internal
                        </p>
                    </div>
                </Link>
            </div>

            <div className="flex-1 overflow-y-auto px-4 py-5">
                <NavigationGroups groups={groups} onNavigate={onNavigate} />
            </div>

            <div className="border-t border-slate-200 p-4">
                <div className="rounded-lg bg-slate-950 p-4 text-white">
                    <p className="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-300">
                        Role Aktif
                    </p>
                    <p className="mt-2 text-sm font-semibold">{primaryRole}</p>
                    <p className="mt-1 truncate text-xs text-slate-300">
                        {user.email}
                    </p>
                </div>
            </div>
        </>
    );
}
