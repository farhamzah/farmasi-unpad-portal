<?php

namespace App\Http\Requests;

use App\Models\FlyerTemplate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFlyerTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', FlyerTemplate::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', Rule::unique('flyer_templates', 'code')],
            'description' => ['nullable', 'string'],
            'layout_config' => ['nullable', 'json'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
