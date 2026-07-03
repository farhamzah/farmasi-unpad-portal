<?php

namespace App\Http\Requests;

use App\Support\ApprovalDecisions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationApprovalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', 'string', Rule::in(ApprovalDecisions::values())],
            'comments' => ['nullable', 'string'],
        ];
    }
}
