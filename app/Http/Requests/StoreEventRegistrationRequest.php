<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');

        return $event instanceof Event && $this->user()?->can('register', $event);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'presentation_type' => ['nullable', 'string', Rule::in([
                'paper',
                'journal_review',
                'proposal',
                'result',
                'department_topic',
                'other',
            ])],
            'journal_title' => ['nullable', 'string', 'max:255'],
            'journal_url' => ['nullable', 'url', 'max:255'],
            'doi' => ['nullable', 'string', 'max:255'],
            'abstract' => ['nullable', 'string'],
            'document_drive_link' => ['nullable', 'url', 'max:255'],
            'presentation_drive_link' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
