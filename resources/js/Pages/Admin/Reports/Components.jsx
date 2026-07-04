import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

const reportLinks = [
    ['Overview', 'admin.reports.index'],
    ['Events', 'admin.reports.events'],
    ['Registrations', 'admin.reports.registrations'],
    ['Attendance', 'admin.reports.attendance'],
    ['Zoom attendance', 'admin.reports.zoom-attendance'],
    ['Guidance logs', 'admin.reports.guidance-logs'],
];

export function ReportLayout({ title, description, children }) {
    return (
        <AuthenticatedLayout
            header={
                <div>
                    <p className="text-sm font-medium text-emerald-700">
                        Operational reporting
                    </p>
                    <h2 className="mt-1 text-2xl font-semibold leading-tight text-slate-950">
                        {title}
                    </h2>
                    {description && (
                        <p className="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                            {description}
                        </p>
                    )}
                </div>
            }
        >
            <Head title={title} />

            <div className="bg-slate-100 py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-5 overflow-x-auto rounded-lg border border-slate-200 bg-white p-2 shadow-sm">
                        <div className="flex min-w-max gap-1">
                            {reportLinks.map(([label, routeName]) => (
                                <Link
                                    key={routeName}
                                    href={route(routeName)}
                                    className={`rounded-md px-3 py-2 text-sm font-semibold transition ${
                                        route().current(routeName)
                                            ? 'bg-emerald-700 text-white'
                                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950'
                                    }`}
                                >
                                    {label}
                                </Link>
                            ))}
                        </div>
                    </div>

                    {children}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

export function SummaryCards({ cards }) {
    return (
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {cards.map((card) => (
                <div
                    key={card.label}
                    className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"
                >
                    <div className={`h-1.5 w-12 rounded ${card.accent}`} />
                    <p className="mt-4 text-3xl font-semibold text-slate-950">
                        {card.value ?? 0}
                    </p>
                    <p className="mt-1 text-sm font-medium text-slate-600">
                        {card.label}
                    </p>
                </div>
            ))}
        </div>
    );
}

export function FilterPanel({
    filters = {},
    departments = [],
    eventOptions = [],
    studentOptions = [],
    supervisorOptions = [],
    statuses = [],
    matchStatuses = [],
    submitRoute,
    exportRoute,
    children,
}) {
    const { data, setData, get, processing } = useForm({
        department_id: filters.department_id ?? '',
        event_id: filters.event_id ?? '',
        status: filters.status ?? '',
        match_status: filters.match_status ?? '',
        student_id: filters.student_id ?? '',
        supervisor_id: filters.supervisor_id ?? '',
        date_from: filters.date_from ?? '',
        date_to: filters.date_to ?? '',
    });

    const submit = (e) => {
        e.preventDefault();
        get(route(submitRoute), {
            preserveScroll: true,
            preserveState: true,
        });
    };

    const exportHref = () => {
        const query = new URLSearchParams();

        Object.entries(data).forEach(([key, value]) => {
            if (value !== '') {
                query.append(key, value);
            }
        });

        const suffix = query.toString();

        return `${route(exportRoute)}${suffix ? `?${suffix}` : ''}`;
    };

    return (
        <form
            onSubmit={submit}
            className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm"
        >
            <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                {departments.length > 1 && (
                    <SelectField
                        label="Department"
                        value={data.department_id}
                        onChange={(value) => setData('department_id', value)}
                        options={departments}
                    />
                )}

                {eventOptions.length > 0 && (
                    <SelectField
                        label="Event"
                        value={data.event_id}
                        onChange={(value) => setData('event_id', value)}
                        options={eventOptions}
                    />
                )}

                {studentOptions.length > 0 && (
                    <SelectField
                        label="Student"
                        value={data.student_id}
                        onChange={(value) => setData('student_id', value)}
                        options={studentOptions}
                    />
                )}

                {supervisorOptions.length > 0 && (
                    <SelectField
                        label="Supervisor"
                        value={data.supervisor_id}
                        onChange={(value) => setData('supervisor_id', value)}
                        options={supervisorOptions}
                    />
                )}

                {statuses.length > 0 && (
                    <SelectField
                        label="Status"
                        value={data.status}
                        onChange={(value) => setData('status', value)}
                        options={statuses.map((status) => ({
                            id: status,
                            name: labelize(status),
                        }))}
                    />
                )}

                {matchStatuses.length > 0 && (
                    <SelectField
                        label="Match status"
                        value={data.match_status}
                        onChange={(value) => setData('match_status', value)}
                        options={matchStatuses.map((status) => ({
                            id: status,
                            name: labelize(status),
                        }))}
                    />
                )}

                <DateField
                    label="Date from"
                    value={data.date_from}
                    onChange={(value) => setData('date_from', value)}
                />

                <DateField
                    label="Date to"
                    value={data.date_to}
                    onChange={(value) => setData('date_to', value)}
                />

                {children}
            </div>

            <div className="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                <Link
                    href={route(submitRoute)}
                    className="inline-flex justify-center rounded-md border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Reset
                </Link>
                <button
                    type="submit"
                    disabled={processing}
                    className="inline-flex justify-center rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800 disabled:opacity-50"
                >
                    Apply filters
                </button>
                <a
                    href={exportHref()}
                    className="inline-flex justify-center rounded-md bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800"
                >
                    Export CSV
                </a>
            </div>
        </form>
    );
}

export function DataTable({ columns, rows, emptyTitle, emptyDescription }) {
    return (
        <div className="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div className="overflow-x-auto">
                <table className="min-w-full divide-y divide-slate-200 text-sm">
                    <thead className="bg-slate-50">
                        <tr>
                            {columns.map((column) => (
                                <th
                                    key={column.key}
                                    scope="col"
                                    className="whitespace-nowrap px-4 py-3 text-left font-semibold text-slate-700"
                                >
                                    {column.label}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100 bg-white">
                        {rows.map((row) => (
                            <tr key={row.id} className="hover:bg-slate-50">
                                {columns.map((column) => (
                                    <td
                                        key={column.key}
                                        className="max-w-xs px-4 py-3 align-top text-slate-700"
                                    >
                                        {column.render
                                            ? column.render(row[column.key], row)
                                            : row[column.key] || '-'}
                                    </td>
                                ))}
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {rows.length === 0 && (
                <div className="px-6 py-12 text-center">
                    <p className="text-base font-semibold text-slate-950">
                        {emptyTitle}
                    </p>
                    <p className="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                        {emptyDescription}
                    </p>
                </div>
            )}
        </div>
    );
}

export function StatusBadge({ value }) {
    if (!value) {
        return <span className="text-slate-400">-</span>;
    }

    return (
        <span className="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-100">
            {labelize(value)}
        </span>
    );
}

export function BooleanBadge({ value }) {
    if (value === null || value === undefined) {
        return <span className="text-slate-400">-</span>;
    }

    return (
        <span
            className={`inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ${
                value
                    ? 'bg-emerald-50 text-emerald-800 ring-emerald-100'
                    : 'bg-amber-50 text-amber-800 ring-amber-100'
            }`}
        >
            {value ? 'Yes' : 'No'}
        </span>
    );
}

export function labelize(value) {
    return String(value ?? '-')
        .replaceAll('_', ' ')
        .replace(/\b\w/g, (letter) => letter.toUpperCase());
}

function SelectField({ label, value, onChange, options }) {
    return (
        <label className="block">
            <span className="text-sm font-semibold text-slate-700">
                {label}
            </span>
            <select
                value={value}
                onChange={(event) => onChange(event.target.value)}
                className="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
            >
                <option value="">All</option>
                {options.map((option) => (
                    <option key={option.id} value={option.id}>
                        {option.name}
                    </option>
                ))}
            </select>
        </label>
    );
}

function DateField({ label, value, onChange }) {
    return (
        <label className="block">
            <span className="text-sm font-semibold text-slate-700">
                {label}
            </span>
            <input
                type="date"
                value={value}
                onChange={(event) => onChange(event.target.value)}
                className="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
            />
        </label>
    );
}
