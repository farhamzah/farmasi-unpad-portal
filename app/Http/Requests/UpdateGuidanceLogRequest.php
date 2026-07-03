<?php

namespace App\Http\Requests;

use App\Models\GuidanceLog;
use App\Support\GuidanceDocumentTypes;
use App\Support\GuidanceMeetingModes;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGuidanceLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        $guidanceLog = $this->route('guidanceLog');

        return $guidanceLog instanceof GuidanceLog
            && ($this->user()?->can('update', $guidanceLog) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'meeting_date' => ['required', 'date'],
            'meeting_mode' => ['required', 'string', Rule::in(GuidanceMeetingModes::values())],
            'topic' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'supervisor_direction' => ['nullable', 'string'],
            'action_items' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date', 'after_or_equal:meeting_date'],
            'document_links' => ['nullable', 'array', 'max:5'],
            'document_links.*.title' => ['required_with:document_links', 'string', 'max:255'],
            'document_links.*.document_type' => ['required_with:document_links', 'string', Rule::in(GuidanceDocumentTypes::values())],
            'document_links.*.drive_url' => ['required_with:document_links', 'url', 'max:2048'],
            'document_links.*.notes' => ['nullable', 'string'],
            'document_links.*.version_label' => ['nullable', 'string', 'max:255'],
        ];
    }
}
