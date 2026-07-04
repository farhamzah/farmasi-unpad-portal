import {
    DataTable,
    FilterPanel,
    ReportLayout,
    StatusBadge,
} from '@/Pages/Admin/Reports/Components';

const columns = [
    { key: 'event_title', label: 'Event' },
    { key: 'department', label: 'Department' },
    { key: 'student_number', label: 'Student number' },
    { key: 'student_name', label: 'Student' },
    { key: 'degree_level', label: 'Degree' },
    { key: 'presentation_title', label: 'Presentation title' },
    { key: 'primary_supervisor', label: 'Primary supervisor' },
    {
        key: 'status',
        label: 'Status',
        render: (value) => <StatusBadge value={value} />,
    },
    { key: 'submitted_at', label: 'Submitted at' },
];

export default function Registrations({
    filters = {},
    departments = [],
    eventOptions = [],
    statuses = [],
    registrations = [],
}) {
    return (
        <ReportLayout
            title="Registration Report"
            description="Monitor student seminar registrations and approval queues without exposing document links."
        >
            <FilterPanel
                filters={filters}
                departments={departments}
                eventOptions={eventOptions}
                statuses={statuses}
                submitRoute="admin.reports.registrations"
                exportRoute="admin.reports.registrations.export"
            />

            <DataTable
                columns={columns}
                rows={registrations}
                emptyTitle="No registrations found"
                emptyDescription="Try another event, status, or date range for your department scope."
            />
        </ReportLayout>
    );
}
