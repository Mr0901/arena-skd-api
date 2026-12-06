<?php

namespace App\Http\Requests\Admin;

use App\Services\QuestionValidationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use InvalidArgumentException;

class QuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'tryout_package_id' => ['nullable', 'integer', 'exists:tryout_packages,id'],
            'category' => ['required', Rule::in(['TWK', 'TIU', 'TKP'])],
            'sub_category' => ['required', 'string', 'max:100'],
            'question_text' => ['required', 'string', 'min:5'],
            'image' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'remove_image' => ['sometimes', 'boolean'],
            'explanation_text' => ['nullable', 'string'],
            'legal_reference' => ['nullable', 'string', 'max:255'],
            'youtube_video_id' => ['nullable', 'string', 'max:50'],
            'options' => ['required', 'array', 'size:5'],
        ];

        foreach (['A', 'B', 'C', 'D', 'E'] as $label) {
            $rules["options.{$label}"] = ['required', 'array'];
            $rules["options.{$label}.option_text"] = ['required', 'string'];
            $rules["options.{$label}.score_weight"] = ['required', 'integer', 'min:0', 'max:5'];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->has('category') || $validator->errors()->has('options*')) {
                return;
            }

            $category = (string) $this->input('category');
            $rawOptions = $this->input('options', []);
            $formattedOptions = [];

            foreach (['A', 'B', 'C', 'D', 'E'] as $label) {
                if (! isset($rawOptions[$label])) {
                    $validator->errors()->add('options', "Opsi {$label} wajib dilengkapi.");

                    return;
                }
                $formattedOptions[] = [
                    'score_weight' => (int) $rawOptions[$label]['score_weight'],
                ];
            }

            try {
                app(QuestionValidationService::class)->validateOptionWeights($category, $formattedOptions);
            } catch (InvalidArgumentException $e) {
                $validator->errors()->add('options', $e->getMessage());
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.required' => 'Kategori soal (TWK/TIU/TKP) wajib dipilih.',
            'sub_category.required' => 'Sub-kategori kisi-kisi resmi wajib diisi.',
            'question_text.required' => 'Teks pertanyaan wajib diisi.',
            'question_text.min' => 'Teks pertanyaan minimal 5 karakter.',
            'image.mimes' => 'Format gambar harus PNG, JPG, JPEG, WEBP, atau SVG.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'options.required' => 'Seluruh 5 opsi jawaban (A-E) wajib diisi.',
            'options.*.option_text.required' => 'Teks pada setiap opsi jawaban wajib diisi.',
            'options.*.score_weight.required' => 'Bobot skor pada setiap opsi wajib diisi.',
        ];
    }
}
