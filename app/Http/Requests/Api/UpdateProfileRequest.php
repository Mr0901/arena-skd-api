<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'formasi_target' => ['sometimes', 'required', Rule::in(['umum', 'cumlaude', 'disabilitas'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'formasi_target.required' => 'Formasi target wajib dipilih.',
            'formasi_target.in' => 'Pilihan formasi target harus umum, cumlaude, atau disabilitas.',
        ];
    }
}
