import {
    DataTable,
    FilterPanel,
    ReportLayout,
    StatusBadge,
} from '@/Pages/Admin/Reports/Components';

const columns = [
    { key: 'student_number', label: 'Student number' },
    { key: 'student_name', label: 'Student' },
    { key: 'department', label: 'Department' },
    { key: 'degree_level', label: 'Degree' },
    { key: 'topic', label: 'Topic' },
    { key: 'meeting_date', label: 'Meeting date' },
    { key: 'meeting_mode', label: 'Mode' },
    { key: 'primary_supervisor', label: 'Primary supervisor' },
    { key: 'deadline', label: 'Deadline' },
    {
        key: 'status',
        label: 'Status',
        render: (value) => <StatusBadge value={value} />,
    },
    { key: 'reviewed_at', label: 'Reviewed at' },
];

export default function GuidanceLogs({
    filters = {},
    departments = [],
    studentOptions = [],
    supervisorOptions = [],
    statuses = [],
    logs = [],
}) {
    return (
        <ReportLayout
            title="Guidance Log Report"
            description="Track supervision logbook progress by department, student, supervisor, and review status."
        >
            <FilterPanel
                filters={filters}
                departments={departments}
                studentOptions={studentOptions}
                supervisorOptions={supervisorOptions}
                statuses={statuses}
                submitRoute="admin.reports.guidance-logs"
                exportRoute="admin.reports.guidance-logs.export"
            />

            <DataTable
                columns={columns}
                rows={logs}
                emptyTitle="No guidance logs found"
                emptyDescription="Guidance entries will appear after students create and submit logbook records."
            />
        </ReportLayout>
    );
}
