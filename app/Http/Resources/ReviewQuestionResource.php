<?php

namespace App\Http\Resources;

use App\Services\ExplanationFormatter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource pembahasan soal lengkap setelah ujian selesai.
 *
 * @mixin \App\Models\Question
 */
class ReviewQuestionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $answer = $this->exam_answer ?? null;

        return [
            'id' => $this->id,
            'category' => $this->category,
            'sub_category' => $this->sub_category,
            'question_text' => $this->question_text,
            'image_url' => $this->image_url,
            'explanation_text' => $this->explanation_text,
            'explanation_structured' => app(ExplanationFormatter::class)->parse($this->explanation_text),
            'legal_reference' => $this->legal_reference,
            'youtube_video_id' => $this->youtube_video_id,
            'user_answer' => $answer ? [
                'selected_option_id' => $answer->selected_option_id,
                'is_doubtful' => $answer->is_doubtful,
                'earned_score' => $answer->earned_score,
            ] : [
                'selected_option_id' => null,
                'is_doubtful' => false,
                'earned_score' => 0,
            ],
            'options' => ReviewOptionResource::collection($this->whenLoaded('options')),
        ];
    }
}
