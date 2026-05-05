<?php

namespace App\Http\Requests\Complaint;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPelapor() === true;
    }

    public function rules(): array
    {
        return [
            'complaint_category_id' => ['required', 'integer', 'exists:complaint_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'min:10'],
            'location' => ['nullable', 'string', 'max:200'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'complaint_category_id.required' => 'Kategori keluhan wajib dipilih.',
            'complaint_category_id.exists' => 'Kategori keluhan tidak valid.',
            'title.required' => 'Judul keluhan wajib diisi.',
            'description.required' => 'Uraian keluhan wajib diisi.',
            'description.min' => 'Uraian keluhan minimal 10 karakter.',
            'attachments.*.mimes' => 'Bukti pendukung harus berupa JPG, PNG, PDF, DOC, atau DOCX.',
            'attachments.*.max' => 'Ukuran setiap bukti pendukung maksimal 5 MB.',
        ];
    }
}
