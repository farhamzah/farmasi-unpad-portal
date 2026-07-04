import {
    BooleanBadge,
    DataTable,
    FilterPanel,
    ReportLayout,
    StatusBadge,
} from '@/Pages/Admin/Reports/Components';

const columns = [
    { key: 'event_title', label: 'Event' },
    { key: 'department', label: 'Department' },
    { key: 'user_name', label: 'User' },
    { key: 'student_number', label: 'Student number' },
    { key: 'check_in_at', label: 'Check-in' },
    { key: 'check_out_at', label: 'Check-out' },
    {
        key: 'status',
        label: 'Status',
        render: (value) => <StatusBadge value={value} />,
    },
    {
        key: 'location_valid',
        label: 'Location',
        render: (value) => <BooleanBadge value={value} />,
    },
    {
        key: 'ip_valid',
        label: 'IP',
        render: (value) => <BooleanBadge value={value} />,
    },
];

export default function Attendance({
    filters = {},
    departments = [],
    eventOptions = [],
    statuses = [],
    records = [],
}) {
    return (
        <ReportLayout
            title="Attendance Report"
            description="Review attendee validation status for QR, location, IP, and manual attendance decisions."
        >
            <FilterPanel
                filters={filters}
                departments={departments}
                eventOptions={eventOptions}
                statuses={statuses}
                submitRoute="admin.reports.attendance"
                exportRoute="admin.reports.attendance.export"
            />

            <DataTable
                columns={columns}
                rows={records}
                emptyTitle="No attendance records found"
                emptyDescription="Attendance will appear after users check in or Zoom rows are matched."
            />
        </ReportLayout>
    );
}
