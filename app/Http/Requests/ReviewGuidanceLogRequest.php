<?php

namespace App\Http\Requests;

use App\Models\GuidanceLog;
use App\Support\GuidanceReviewDecisions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewGuidanceLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        $guidanceLog = $this->route('guidanceLog');

        return $guidanceLog instanceof GuidanceLog
            && ($this->user()?->can('review', $guidanceLog) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', 'string', Rule::in(GuidanceReviewDecisions::values())],
            'review_notes' => [
                Rule::requiredIf(fn () => $this->input('decision') === GuidanceReviewDecisions::REVISION_REQUESTED),
                'nullable',
                'string',
            ],
        ];
    }
}
