<?php

namespace App\Actions;

use App\Models\AttendanceRecord;
use App\Models\Event;
use App\Models\Student;
use App\Models\User;
use App\Models\ZoomAttendanceReport;
use App\Models\ZoomAttendanceReportRow;
use App\Support\AttendanceRecordStatuses;
use App\Support\ZoomAttendanceDuration;
use App\Support\ZoomReportRowMatchStatuses;
use App\Support\ZoomReportStatuses;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProcessZoomAttendanceReport
{
    public function __construct(private readonly ResolveZoomAttendanceSession $resolveSession)
    {
    }

    public function handle(Event $event, User $uploader, UploadedFile $file): ZoomAttendanceReport
    {
        $session = $this->resolveSession->handle($event, $uploader);
        $path = $file->store('zoom-attendance-reports');

        $report = ZoomAttendanceReport::query()->create([
            'event_id' => $event->id,
            'attendance_session_id' => $session->id,
            'uploaded_by_user_id' => $uploader->id,
            'original_filename' => $file->getClientOriginalName(),
            'stored_path' => $path,
            'status' => ZoomReportStatuses::UPLOADED,
        ]);

        try {
            DB::transaction(function () use ($event, $session, $report, $file): void {
                $rows = $this->parseCsv($file);

                foreach ($rows as $row) {
                    [$matchedUser, $matchedStudent] = $this->matchParticipant($row['email']);

                    ZoomAttendanceReportRow::query()->create([
                        'zoom_attendance_report_id' => $report->id,
                        'attendance_session_id' => $session->id,
                        'event_id' => $event->id,
                        'name' => $row['name'],
                        'email' => $row['email'],
                        'join_time' => $row['join_time'],
                        'leave_time' => $row['leave_time'],
                        'duration_minutes' => $row['duration_minutes'],
                        'raw_payload' => $row['raw_payload'],
                        'matched_user_id' => $matchedUser?->id,
                        'matched_student_id' => $matchedStudent?->id,
                        'match_status' => $matchedUser
                            ? ZoomReportRowMatchStatuses::MATCHED
                            : ZoomReportRowMatchStatuses::UNMATCHED,
                    ]);
                }

                $report->forceFill(['status' => ZoomReportStatuses::PARSED])->save();
                $this->syncAttendanceRecords($event, $report);
                $this->updateReportSummary($report);
            });
        } catch (Throwable $exception) {
            $report->forceFill([
                'status' => ZoomReportStatuses::FAILED,
                'error_message' => $exception->getMessage(),
            ])->save();

            throw $exception;
        }

        return $report->refresh();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function parseCsv(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'rb');

        if ($handle === false) {
            throw new \RuntimeException('Unable to read uploaded CSV file.');
        }

        $headers = fgetcsv($handle);

        if (! is_array($headers)) {
            fclose($handle);
            throw new \RuntimeException('CSV file does not contain a header row.');
        }

        $normalizedHeaders = array_map(fn ($header) => $this->normalizeHeader((string) $header), $headers);
        $rows = [];

        while (($values = fgetcsv($handle)) !== false) {
            if ($values === [null] || $values === false) {
                continue;
            }

            $payload = [];

            foreach ($values as $index => $value) {
                $payload[$headers[$index] ?? 'column_'.$index] = is_string($value) ? trim($value) : $value;
            }

            if (collect($payload)->filter(fn ($value) => $value !== null && $value !== '')->isEmpty()) {
                continue;
            }

            $joinTime = $this->parseDate($this->field($values, $normalizedHeaders, ['jointime', 'join']));
            $leaveTime = $this->parseDate($this->field($values, $normalizedHeaders, ['leavetime', 'leave']));
            $durationMinutes = $this->parseDuration(
                $this->field($values, $normalizedHeaders, ['durationminutes', 'durationmins', 'durationmin', 'duration']),
                $joinTime,
                $leaveTime,
            );

            $rows[] = [
                'name' => $this->nullableString($this->field($values, $normalizedHeaders, ['name', 'participantname', 'username'])),
                'email' => $this->normalizeEmail($this->field($values, $normalizedHeaders, ['useremail', 'email', 'emailaddress'])),
                'join_time' => $joinTime,
                'leave_time' => $leaveTime,
                'duration_minutes' => $durationMinutes,
                'raw_payload' => $payload,
            ];
        }

        fclose($handle);

        return $rows;
    }

    /**
     * @param array<int, string|null> $values
     * @param array<int, string> $headers
     * @param array<int, string> $candidates
     */
    private function field(array $values, array $headers, array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            $index = array_search($candidate, $headers, true);

            if ($index !== false) {
                return isset($values[$index]) ? trim((string) $values[$index]) : null;
            }
        }

        return null;
    }

    private function normalizeHeader(string $header): string
    {
        $header = preg_replace('/^\xEF\xBB\xBF/', '', $header) ?? $header;

        return preg_replace('/[^a-z0-9]+/', '', strtolower($header)) ?? '';
    }

    private function nullableString(?string $value): ?string
    {
        $value = $value !== null ? trim($value) : null;

        return $value === '' ? null : $value;
    }

    private function normalizeEmail(?string $email): ?string
    {
        $email = $this->nullableString($email);

        return $email ? strtolower($email) : null;
    }

    private function parseDate(?string $value): ?CarbonImmutable
    {
        $value = $this->nullableString($value);

        if (! $value) {
            return null;
        }

        try {
            return CarbonImmutable::parse($value);
        } catch (Throwable) {
            return null;
        }
    }

    private function parseDuration(?string $value, ?CarbonImmutable $joinTime, ?CarbonImmutable $leaveTime): int
    {
        $value = $this->nullableString($value);

        if ($value !== null && is_numeric($value)) {
            return max(0, (int) round((float) $value));
        }

        if ($value !== null && preg_match('/\d+/', $value, $matches) === 1) {
            return max(0, (int) $matches[0]);
        }

        if ($joinTime && $leaveTime && $leaveTime->gt($joinTime)) {
            return (int) $joinTime->diffInMinutes($leaveTime);
        }

        return 0;
    }

    /**
     * @return array{0: User|null, 1: Student|null}
     */
    private function matchParticipant(?string $email): array
    {
        if (! $email) {
            return [null, null];
        }

        $user = User::query()
            ->with('student')
            ->whereRaw('lower(email) = ?', [$email])
            ->first();

        if ($user) {
            return [$user, $user->student];
        }

        $student = Student::query()
            ->with('user')
            ->whereRaw('lower(email) = ?', [$email])
            ->whereNotNull('user_id')
            ->first();

        return $student?->user ? [$student->user, $student] : [null, null];
    }

    private function syncAttendanceRecords(Event $event, ZoomAttendanceReport $report): void
    {
        $report->loadMissing('attendanceSession');
        $threshold = ZoomAttendanceDuration::thresholdMinutes($event);

        $report->rows()
            ->whereNotNull('matched_user_id')
            ->with(['matchedUser.student'])
            ->get()
            ->groupBy('matched_user_id')
            ->each(function (Collection $rows) use ($event, $report, $threshold): void {
                /** @var ZoomAttendanceReportRow $firstRow */
                $firstRow = $rows->first();
                $user = $firstRow->matchedUser;

                if (! $user || ! $report->attendanceSession) {
                    return;
                }

                $durationMinutes = (int) $rows->sum('duration_minutes');
                $joinTime = $rows->pluck('join_time')->filter()->sort()->first();
                $leaveTime = $rows->pluck('leave_time')->filter()->sort()->last();
                $record = $this->upsertAttendanceRecord(
                    $event,
                    $report->attendanceSession,
                    $user,
                    $durationMinutes,
                    $joinTime,
                    $leaveTime,
                    $threshold,
                );

                ZoomAttendanceReportRow::query()
                    ->whereIn('id', $rows->pluck('id'))
                    ->update(['attendance_record_id' => $record->id]);
            });

        $report->forceFill([
            'status' => ZoomReportStatuses::PROCESSED,
            'processed_at' => now(),
        ])->save();
    }

    private function upsertAttendanceRecord(
        Event $event,
        \App\Models\AttendanceSession $session,
        User $user,
        int $durationMinutes,
        mixed $joinTime,
        mixed $leaveTime,
        int $threshold,
    ): AttendanceRecord {
        $record = AttendanceRecord::query()
            ->where('attendance_session_id', $session->id)
            ->where('user_id', $user->id)
            ->first();

        if ($record && $this->preservesManualReview($record)) {
            return $record;
        }

        $status = $durationMinutes >= $threshold
            ? AttendanceRecordStatuses::VALID
            : AttendanceRecordStatuses::NEEDS_REVIEW;

        return AttendanceRecord::query()->updateOrCreate(
            [
                'attendance_session_id' => $session->id,
                'user_id' => $user->id,
            ],
            [
                'event_id' => $event->id,
                'student_id' => $user->student?->id,
                'check_in_at' => $joinTime,
                'check_out_at' => $leaveTime,
                'status' => $status,
                'validation_notes' => 'Zoom duration: '.$durationMinutes.' minutes; threshold: '.$threshold.' minutes.',
            ],
        );
    }

    private function preservesManualReview(AttendanceRecord $record): bool
    {
        return $record->reviewed_by_user_id !== null
            && in_array($record->status, [AttendanceRecordStatuses::MANUAL_VALID, AttendanceRecordStatuses::INVALID], true);
    }

    private function updateReportSummary(ZoomAttendanceReport $report): void
    {
        $report->forceFill([
            'total_rows' => $report->rows()->count(),
            'matched_rows' => $report->rows()
                ->whereIn('match_status', [ZoomReportRowMatchStatuses::MATCHED, ZoomReportRowMatchStatuses::MANUALLY_MATCHED])
                ->count(),
            'unmatched_rows' => $report->rows()
                ->where('match_status', ZoomReportRowMatchStatuses::UNMATCHED)
                ->count(),
        ])->save();
    }
}
