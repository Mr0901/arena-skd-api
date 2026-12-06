<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class SaveExamAnswerRequest extends FormRequest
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
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'selected_option_id' => ['nullable', 'integer', 'exists:question_options,id'],
            'is_doubtful' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'question_id.required' => 'ID soal wajib disertakan.',
            'question_id.exists' => 'Soal tidak ditemukan.',
            'selected_option_id.exists' => 'Opsi jawaban yang dipilih tidak valid.',
            'is_doubtful.boolean' => 'Status ragu-ragu harus bernilai boolean.',
        ];
    }
}
