<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuidanceLog;
use App\Support\UserRoles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class GuidanceLogController extends Controller
{
    public function index(Request $request): Response
    {
        $logs = GuidanceLog::query()
            ->with(['student.department', 'student.studyProgram'])
            ->when(
                ! $request->user()->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS),
                fn ($query) => $query->whereHas('student', fn ($studentQuery) => $studentQuery
                    ->whereIn('department_id', $request->user()->manageableDepartmentIds()))
            )
            ->latest('meeting_date')
            ->latest()
            ->get()
            ->map(fn (GuidanceLog $guidanceLog) => $this->summary($guidanceLog));

        return Inertia::render('Admin/GuidanceLogs/Index', [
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

        return Inertia::render('Admin/GuidanceLogs/Show', [
            'guidanceLog' => $this->detail($guidanceLog),
        ]);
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
            'study_program' => $guidanceLog->student?->studyProgram?->name,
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
