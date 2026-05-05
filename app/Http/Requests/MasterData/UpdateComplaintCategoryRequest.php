<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role?->code, ['super_admin', 'manajemen'], true);
    }

    public function rules(): array
    {
        return [
            'service_unit_id' => ['nullable', 'integer', 'exists:service_units,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', Rule::in(['low', 'normal', 'high', 'urgent'])],
            'sla_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
