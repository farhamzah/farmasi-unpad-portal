<?php

namespace App\Actions;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\ZoomAttendanceReportRow;
use App\Support\ZoomReportRowMatchStatuses;

class IgnoreZoomAttendanceRow
{
    public function handle(ZoomAttendanceReportRow $row, User $reviewer, ?string $notes = null): ZoomAttendanceReportRow
    {
        $row->loadMissing('report');
        $row->forceFill([
            'match_status' => ZoomReportRowMatchStatuses::IGNORED,
        ])->save();

        $row->report?->forceFill([
            'matched_rows' => $row->report->rows()
                ->whereIn('match_status', [ZoomReportRowMatchStatuses::MATCHED, ZoomReportRowMatchStatuses::MANUALLY_MATCHED])
                ->count(),
            'unmatched_rows' => $row->report->rows()
                ->where('match_status', ZoomReportRowMatchStatuses::UNMATCHED)
                ->count(),
        ])->save();

        AuditLog::query()->create([
            'user_id' => $reviewer->id,
            'auditable_type' => ZoomAttendanceReportRow::class,
            'auditable_id' => $row->id,
            'action' => 'zoom_report_row.ignored',
            'metadata' => [
                'notes' => $notes,
            ],
        ]);

        return $row->refresh();
    }
}
