import {
    ReportLayout,
    SummaryCards,
} from '@/Pages/Admin/Reports/Components';
import { Link } from '@inertiajs/react';

const cards = (summary) => [
    {
        label: 'Total events',
        value: summary.totalEvents,
        accent: 'bg-emerald-700',
    },
    {
        label: 'Published events',
        value: summary.publishedEvents,
        accent: 'bg-cyan-700',
    },
    {
        label: 'Pending supervisor',
        value: summary.registrationsPendingSupervisor,
        accent: 'bg-amber-600',
    },
    {
        label: 'Pending department head',
        value: summary.registrationsPendingDepartmentHead,
        accent: 'bg-violet-700',
    },
    {
        label: 'Attendance needs review',
        value: summary.attendanceNeedsReview,
        accent: 'bg-rose-700',
    },
    {
        label: 'Guidance submitted',
        value: summary.guidanceSubmitted,
        accent: 'bg-blue-700',
    },
    {
        label: 'Guidance revisions',
        value: summary.guidanceRevisionRequested,
        accent: 'bg-orange-600',
    },
];

const reports = [
    {
        title: 'Event report',
        routeName: 'admin.reports.events',
        description: 'Recap event status, mode, schedule, and registration volume.',
    },
    {
        title: 'Registration report',
        routeName: 'admin.reports.registrations',
        description: 'Track submitted seminar registrations and approval status.',
    },
    {
        title: 'Attendance report',
        routeName: 'admin.reports.attendance',
        description: 'Review check-in, check-out, validation, and manual review status.',
    },
    {
        title: 'Zoom attendance report',
        routeName: 'admin.reports.zoom-attendance',
        description: 'Audit processed Zoom CSV rows, duration, and match status.',
    },
    {
        title: 'Guidance log report',
        routeName: 'admin.reports.guidance-logs',
        description: 'Monitor logbook submission, revision, and approval progress.',
    },
];

export default function Index({ summary = {} }) {
    return (
        <ReportLayout
            title="Reports"
            description="Operational recaps are scoped by your active department access and can be exported as CSV."
        >
            <SummaryCards cards={cards(summary)} />

            <div className="mt-6 grid gap-4 lg:grid-cols-2">
                {reports.map((report) => (
                    <Link
                        key={report.routeName}
                        href={route(report.routeName)}
                        className="rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50"
                    >
                        <p className="text-base font-semibold text-slate-950">
                            {report.title}
                        </p>
                        <p className="mt-2 text-sm leading-6 text-slate-600">
                            {report.description}
                        </p>
                    </Link>
                ))}
            </div>
        </ReportLayout>
    );
}
