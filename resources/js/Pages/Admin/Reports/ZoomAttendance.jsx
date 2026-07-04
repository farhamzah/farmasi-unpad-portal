import {
    DataTable,
    FilterPanel,
    ReportLayout,
    StatusBadge,
} from '@/Pages/Admin/Reports/Components';

const columns = [
    { key: 'event_title', label: 'Event' },
    { key: 'department', label: 'Department' },
    { key: 'name', label: 'Name' },
    { key: 'email', label: 'Email' },
    { key: 'duration_minutes', label: 'Duration' },
    {
        key: 'match_status',
        label: 'Match status',
        render: (value) => <StatusBadge value={value} />,
    },
    {
        key: 'attendance_record_status',
        label: 'Attendance status',
        render: (value) => <StatusBadge value={value} />,
    },
];

export default function ZoomAttendance({
    filters = {},
    departments = [],
    eventOptions = [],
    matchStatuses = [],
    rows = [],
}) {
    return (
        <ReportLayout
            title="Zoom Attendance Report"
            description="Audit processed CSV rows, duration aggregation, matching, and ignored participants."
        >
            <FilterPanel
                filters={filters}
                departments={departments}
                eventOptions={eventOptions}
                matchStatuses={matchStatuses}
                submitRoute="admin.reports.zoom-attendance"
                exportRoute="admin.reports.zoom-attendance.export"
            />

            <DataTable
                columns={columns}
                rows={rows}
                emptyTitle="No Zoom attendance rows found"
                emptyDescription="Upload a Zoom CSV on an online or hybrid event to populate this report."
            />
        </ReportLayout>
    );
}
