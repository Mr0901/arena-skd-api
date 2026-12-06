<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionReportRequest extends FormRequest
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
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.required' => 'Alasan laporan soal wajib diisi.',
            'reason.min' => 'Alasan laporan minimal 10 karakter agar tim QA dapat menindaklanjuti.',
            'reason.max' => 'Alasan laporan maksimal 1000 karakter.',
        ];
    }
}
