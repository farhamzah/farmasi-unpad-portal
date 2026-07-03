<?php

namespace App\Http\Requests;

use App\Models\Department;
use App\Support\EventModes;
use App\Support\EventScheduleTypes;
use App\Support\EventTypes;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        $department = Department::query()->find($this->integer('department_id'));

        return $department
            && $this->user()?->can('create', \App\Models\Event::class)
            && $this->user()?->canManageDepartment($department);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_type' => ['required', 'string', Rule::in(EventTypes::values())],
            'schedule_type' => ['required', 'string', Rule::in(EventScheduleTypes::values())],
            'mode' => ['required', 'string', Rule::in(EventModes::values())],
            'location' => ['nullable', 'string', 'max:255'],
            'zoom_link' => ['nullable', 'url', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'registration_opens_at' => ['nullable', 'date'],
            'registration_closes_at' => ['nullable', 'date', 'after_or_equal:registration_opens_at'],
            'presenter_quota' => ['nullable', 'integer', 'min:1'],
            'participant_quota' => ['nullable', 'integer', 'min:1'],
            'open_registration' => ['nullable', 'boolean'],
        ];
    }
}
