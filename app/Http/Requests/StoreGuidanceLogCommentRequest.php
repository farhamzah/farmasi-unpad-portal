<?php

namespace App\Http\Requests;

use App\Models\GuidanceLog;
use Illuminate\Foundation\Http\FormRequest;

class StoreGuidanceLogCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $guidanceLog = $this->route('guidanceLog');

        return $guidanceLog instanceof GuidanceLog
            && ($this->user()?->can('comment', $guidanceLog) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'comment' => ['required', 'string'],
            'is_internal' => ['nullable', 'boolean'],
        ];
    }
}
