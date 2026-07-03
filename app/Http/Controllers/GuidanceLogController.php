<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuidanceLogRequest;
use App\Http\Requests\UpdateGuidanceLogRequest;
use App\Models\GuidanceLog;
use App\Models\GuidanceLogDocumentLink;
use App\Support\GuidanceLogStatuses;
use App\Support\GuidanceMeetingModes;
use App\Support\GuidanceDocumentTypes;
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
        $student = $request->user()->student;
        abort_if(! $student || ! $student->is_active, 403);

        $logs = GuidanceLog::query()
            ->with('student.department')
            ->where('student_id', $student->id)
            ->latest('meeting_date')
            ->latest()
            ->get()
            ->map(fn (GuidanceLog $guidanceLog) => $this->summary($guidanceLog));

        return Inertia::render('GuidanceLogs/Index', [
            'logs' => $logs,
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', GuidanceLog::class);

        return Inertia::render('GuidanceLogs/Form', [
            'guidanceLog' => null,
            'options' => $this->options(),
        ]);
    }

    public function store(StoreGuidanceLogRequest $request): RedirectResponse
    {
        $student = $request->user()->student;
        abort_if(! $student || ! $student->is_active, 403);

        $guidanceLog = DB::transaction(function () use ($request, $student): GuidanceLog {
            $guidanceLog = GuidanceLog::query()->create([
                ...$this->logAttributes($request->validated()),
                'student_id' => $student->id,
                'created_by_user_id' => $request->user()->id,
                'status' => GuidanceLogStatuses::DRAFT,
            ]);

            $this->syncDocumentLinks($guidanceLog, $request->validated('document_links', []));

            return $guidanceLog;
        });

        return redirect()->route('guidance-logs.show', $guidanceLog)
            ->with('status', 'Guidance log saved as draft.');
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
            'reviewedByLecturer',
        ]);

        return Inertia::render('GuidanceLogs/Show', [
            'guidanceLog' => $this->detail($guidanceLog),
            'canEdit' => request()->user()?->can('update', $guidanceLog) ?? false,
            'canSubmit' => request()->user()?->can('submit', $guidanceLog) ?? false,
        ]);
    }

    public function edit(GuidanceLog $guidanceLog): Response
    {
        Gate::authorize('update', $guidanceLog);

        $guidanceLog->load('documentLinks');

        return Inertia::render('GuidanceLogs/Form', [
            'guidanceLog' => $this->detail($guidanceLog),
            'options' => $this->options(),
        ]);
    }

    public function update(UpdateGuidanceLogRequest $request, GuidanceLog $guidanceLog): RedirectResponse
    {
        DB::transaction(function () use ($request, $guidanceLog): void {
            $guidanceLog->update($this->logAttributes($request->validated()));
            $this->syncDocumentLinks($guidanceLog, $request->validated('document_links', []));
        });

        return redirect()->route('guidance-logs.show', $guidanceLog)
            ->with('status', 'Guidance log updated.');
    }

    public function submit(Request $request, GuidanceLog $guidanceLog): RedirectResponse
    {
        Gate::authorize('submit', $guidanceLog);

        $guidanceLog->update([
            'status' => GuidanceLogStatuses::SUBMITTED,
            'submitted_at' => now(),
            'reviewed_by_lecturer_id' => null,
            'reviewed_by_user_id' => null,
            'reviewed_at' => null,
            'review_notes' => null,
        ]);

        return redirect()->route('guidance-logs.show', $guidanceLog)
            ->with('status', 'Guidance log submitted to supervisor.');
    }

    /**
     * @param array<string, mixed> $validated
     * @return array<string, mixed>
     */
    private function logAttributes(array $validated): array
    {
        return [
            'meeting_date' => $validated['meeting_date'],
            'meeting_mode' => $validated['meeting_mode'],
            'topic' => $validated['topic'],
            'summary' => $validated['summary'],
            'supervisor_direction' => $validated['supervisor_direction'] ?? null,
            'action_items' => $validated['action_items'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $links
     */
    private function syncDocumentLinks(GuidanceLog $guidanceLog, array $links): void
    {
        $guidanceLog->documentLinks()->delete();

        foreach ($links as $link) {
            if (! isset($link['title'], $link['document_type'], $link['drive_url'])) {
                continue;
            }

            GuidanceLogDocumentLink::query()->create([
                'guidance_log_id' => $guidanceLog->id,
                'title' => $link['title'],
                'document_type' => $link['document_type'],
                'drive_url' => $link['drive_url'],
                'notes' => $link['notes'] ?? null,
                'version_label' => $link['version_label'] ?? null,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function options(): array
    {
        return [
            'meetingModes' => GuidanceMeetingModes::values(),
            'documentTypes' => GuidanceDocumentTypes::values(),
        ];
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
