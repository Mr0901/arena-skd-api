<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource soal saat ujian berlangsung.
 * DILARANG menyertakan explanation_text, legal_reference, youtube_video_id, atau bobot skor.
 *
 * @mixin \App\Models\Question
 */
class ExamQuestionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'sub_category' => $this->sub_category,
            'question_text' => $this->question_text,
            'image_url' => $this->image_url,
            'options' => ExamOptionResource::collection($this->whenLoaded('options')),
        ];
    }
}
