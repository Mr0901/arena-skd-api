<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFormasiRequest extends FormRequest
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
            'formasi_target' => ['required', Rule::in(['umum', 'cumlaude', 'disabilitas'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'formasi_target.required' => 'Formasi target wajib dipilih.',
            'formasi_target.in' => 'Pilihan formasi target harus umum, cumlaude, atau disabilitas.',
        ];
    }
}
