<?php

namespace App\Http\Requests\Complaint;

use Illuminate\Foundation\Http\FormRequest;

class EscalateComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role?->code, ['admin_unit', 'super_admin'], true);
    }

    public function rules(): array
    {
        return [
            'to_unit_id' => ['nullable', 'integer', 'exists:service_units,id'],
            'escalated_to' => ['nullable', 'integer', 'exists:users,id'],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }
}
