<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewGuidanceLogRequest;
use App\Http\Requests\StoreGuidanceLogCommentRequest;
use App\Models\AuditLog;
use App\Models\GuidanceLog;
use App\Support\GuidanceLogStatuses;
use App\Support\GuidanceReviewDecisions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class GuidanceLogController extends Controller
{
    public function index(Request $request): Response
    {
        $lecturer = $request->user()->lecturer;
        abort_if(! $lecturer || ! $lecturer->is_active, 403);

        $logs = GuidanceLog::query()
            ->with(['student.department', 'student.supervisors'])
            ->whereHas('student.supervisors', fn ($query) => $query
                ->where('lecturer_id', $lecturer->id)
                ->where('is_active', true))
            ->whereIn('status', [
                GuidanceLogStatuses::SUBMITTED,
                GuidanceLogStatuses::REVISION_REQUESTED,
            ])
            ->latest('submitted_at')
            ->latest()
            ->get()
            ->map(fn (GuidanceLog $guidanceLog) => $this->summary($guidanceLog));

        return Inertia::render('Supervisor/GuidanceLogs/Index', [
            'logs' => $logs,
        ]);
    }

    public function show(GuidanceLog $guidanceLog): Response
    {
        Gate::authorize('view', $guidanceLog);

        $guidanceLog->load([
            'student.department',
            'student.studyProgram',
            'documentLinks',
            'comments.user',
            'comments.lecturer',
            'reviewedByUser',
        ]);

        return Inertia::render('Supervisor/GuidanceLogs/Show', [
            'guidanceLog' => $this->detail($guidanceLog),
            'canReview' => request()->user()?->can('review', $guidanceLog) ?? false,
            'canComment' => request()->user()?->can('comment', $guidanceLog) ?? false,
        ]);
    }

    public function review(ReviewGuidanceLogRequest $request, GuidanceLog $guidanceLog): RedirectResponse
    {
        DB::transaction(function () use ($request, $guidanceLog): void {
            $decision = $request->validated('decision');

            $guidanceLog->update([
                'status' => $decision,
                'reviewed_by_lecturer_id' => $request->user()->lecturer?->id,
                'reviewed_by_user_id' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $request->validated('review_notes'),
            ]);

            AuditLog::query()->create([
                'user_id' => $request->user()->id,
                'auditable_type' => GuidanceLog::class,
                'auditable_id' => $guidanceLog->id,
                'action' => $decision === GuidanceReviewDecisions::APPROVED
                    ? 'guidance_log.approved'
                    : 'guidance_log.revision_requested',
                'metadata' => [
                    'decision' => $decision,
                    'review_notes' => $request->validated('review_notes'),
                ],
            ]);
        });

        return redirect()->route('supervisor.guidance-logs.show', $guidanceLog)
            ->with('status', 'Guidance log review recorded.');
    }

    public function comment(StoreGuidanceLogCommentRequest $request, GuidanceLog $guidanceLog): RedirectResponse
    {
        $guidanceLog->comments()->create([
            'user_id' => $request->user()->id,
            'lecturer_id' => $request->user()->lecturer?->id,
            'comment' => $request->validated('comment'),
            'is_internal' => (bool) $request->boolean('is_internal'),
        ]);

        return redirect()->route('supervisor.guidance-logs.show', $guidanceLog)
            ->with('status', 'Comment added.');
    }

    /**
     * @return array<string, mixed>
     */
    private function summary(GuidanceLog $guidanceLog): array
    {
        return [
            'id' => $guidanceLog->id,
            'student' => $guidanceLog->student?->name,
            'department' => $guidanceLog->student?->department?->name,
            'meeting_date' => $guidanceLog->meeting_date?->toDateString(),
            'topic' => $guidanceLog->topic,
            'status' => $guidanceLog->status,
            'submitted_at' => $guidanceLog->submitted_at?->toISOString(),
            'reviewed_at' => $guidanceLog->reviewed_at?->toISOString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function detail(GuidanceLog $guidanceLog): array
    {
        return [
            ...$this->summary($guidanceLog),
            'meeting_mode' => $guidanceLog->meeting_mode,
            'summary' => $guidanceLog->summary,
            'supervisor_direction' => $guidanceLog->supervisor_direction,
            'action_items' => $guidanceLog->action_items,
            'deadline' => $guidanceLog->deadline?->toDateString(),
            'review_notes' => $guidanceLog->review_notes,
            'reviewed_by' => $guidanceLog->reviewedByUser?->name,
            'study_program' => $guidanceLog->student?->studyProgram?->name,
            'document_links' => $guidanceLog->documentLinks
                ->map(fn ($link) => [
                    'id' => $link->id,
                    'title' => $link->title,
                    'document_type' => $link->document_type,
                    'drive_url' => $link->drive_url,
                    'notes' => $link->notes,
                    'version_label' => $link->version_label,
                ])
                ->values(),
            'comments' => $guidanceLog->comments
                ->sortBy('created_at')
                ->map(fn ($comment) => [
                    'id' => $comment->id,
                    'author' => $comment->user?->name,
                    'lecturer' => $comment->lecturer?->name,
                    'comment' => $comment->comment,
                    'is_internal' => $comment->is_internal,
                    'created_at' => $comment->created_at?->toISOString(),
                ])
                ->values(),
        ];
    }
}
