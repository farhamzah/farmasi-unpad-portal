import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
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

export default function Dashboard({
    auth,
    masterData = {},
    userRoles = [],
    manageableDepartmentIds = [],
    workflowLinks = [],
}) {
    return (
        <AuthenticatedLayout
            header={
                <div>
                    <p className="text-sm font-medium text-emerald-700">
                        Portal Seminar & Bimbingan Farmasi Unpad
                    </p>
                    <h2 className="mt-1 text-2xl font-semibold leading-tight text-slate-900">
                        Dashboard
                    </h2>
                </div>
            }
        >
            <Head title="Dashboard" />

            <div className="py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p className="text-sm font-medium text-slate-500">
                            Signed in as
                        </p>
                        <h3 className="mt-1 text-xl font-semibold text-slate-950">
                            {auth.user.name}
                        </h3>
                        <p className="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                            This dashboard exposes the available seminar,
                            attendance, flyer, and guidance logbook workflow
                            entry points for your role.
                        </p>
                        <div className="mt-4 flex flex-wrap gap-2">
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

                    <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {Object.entries(masterDataLabels).map(([key, label]) => (
                            <div
                                key={key}
                                className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"
                            >
                                <div className="h-1.5 w-10 rounded bg-emerald-700" />
                                <p className="mt-4 text-3xl font-semibold text-slate-950">
                                    {masterData[key] ?? 0}
                                </p>
                                <h4 className="mt-1 text-sm font-medium text-slate-600">
                                    {label}
                                </h4>
                            </div>
                        ))}
                    </div>

                    <div className="mt-6 grid gap-4 lg:grid-cols-[1fr_1.4fr]">
                        <div className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h4 className="text-base font-semibold text-slate-950">
                                Department scope
                            </h4>
                            <p className="mt-2 text-sm leading-6 text-slate-600">
                                This account can manage{' '}
                                <span className="font-semibold text-slate-900">
                                    {manageableDepartmentIds.length}
                                </span>{' '}
                                active department scope
                                {manageableDepartmentIds.length === 1 ? '' : 's'}.
                            </p>
                        </div>

                        <div className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h4 className="text-base font-semibold text-slate-950">
                                Workflow links
                            </h4>
                            <div className="mt-4 grid gap-3 sm:grid-cols-2">
                                {workflowLinks.map((link) => (
                                    <Link
                                        key={link.routeName}
                                        href={route(link.routeName)}
                                        className="rounded-md border border-slate-200 px-3 py-3 text-sm transition hover:border-emerald-200 hover:bg-emerald-50"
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
