<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TryoutPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $isFree = $this->boolean('is_free');

        $this->merge([
            'is_free' => $isFree,
            'is_active' => $this->boolean('is_active'),
            'price' => $isFree ? 0 : (int) ($this->input('price', 0) ?? 0),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', Rule::in(['cat_full', 'mini_quiz', 'akbar'])],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'is_free' => ['required', 'boolean'],
            'price' => ['required', 'integer', 'min:0'],
            'start_at' => ['nullable', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul paket tryout wajib diisi.',
            'type.required' => 'Tipe paket wajib dipilih.',
            'type.in' => 'Tipe paket tidak valid.',
            'duration_minutes.required' => 'Durasi ujian (menit) wajib diisi.',
            'duration_minutes.min' => 'Durasi ujian minimal 1 menit.',
            'end_at.after_or_equal' => 'Waktu selesai harus sama atau setelah waktu mulai.',
        ];
    }
}
