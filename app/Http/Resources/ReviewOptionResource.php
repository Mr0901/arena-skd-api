<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource opsi jawaban pada halaman pembahasan (hanya setelah ujian selesai).
 *
 * @mixin \App\Models\QuestionOption
 */
class ReviewOptionResource extends JsonResource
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
            'score_weight' => $this->score_weight,
            'is_max_score' => $this->score_weight === 5,
        ];
    }
}
