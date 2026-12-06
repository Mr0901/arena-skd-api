<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource opsi jawaban saat ujian berlangsung.
 * DILARANG keras menyertakan score_weight atau indikator kunci jawaban.
 *
 * @mixin \App\Models\QuestionOption
 */
class ExamOptionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'option_label' => $this->option_label,
            'option_text' => $this->option_text,
            'image_url' => $this->image_url,
        ];
    }
}
