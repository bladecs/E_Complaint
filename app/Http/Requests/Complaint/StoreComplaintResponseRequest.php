<?php

namespace App\Http\Requests\Complaint;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role?->code, ['admin_unit', 'super_admin'], true);
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:5'],
            'visibility' => ['required', 'in:public,internal'],
            'status_after' => ['nullable', 'in:in_progress,waiting_response,resolved,rejected'],
        ];
    }
}
