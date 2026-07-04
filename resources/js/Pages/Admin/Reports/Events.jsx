import {
    DataTable,
    FilterPanel,
    ReportLayout,
    StatusBadge,
} from '@/Pages/Admin/Reports/Components';

const columns = [
    { key: 'title', label: 'Title' },
    { key: 'department', label: 'Department' },
    { key: 'event_type', label: 'Type' },
    { key: 'schedule_type', label: 'Schedule' },
    { key: 'mode', label: 'Mode' },
    {
        key: 'status',
        label: 'Status',
        render: (value) => <StatusBadge value={value} />,
    },
    { key: 'starts_at', label: 'Starts at' },
    { key: 'ends_at', label: 'Ends at' },
    { key: 'registration_count', label: 'Registrations' },
];

export default function Events({
    filters = {},
    departments = [],
    statuses = [],
    events = [],
}) {
    return (
        <ReportLayout
            title="Event Report"
            description="Filter seminar and event operations by department, status, and schedule date."
        >
            <FilterPanel
                filters={filters}
                departments={departments}
                statuses={statuses}
                submitRoute="admin.reports.events"
                exportRoute="admin.reports.events.export"
            />

            <DataTable
                columns={columns}
                rows={events}
                emptyTitle="No events found"
                emptyDescription="Adjust the filters or create events in your department scope before exporting."
            />
        </ReportLayout>
    );
}
