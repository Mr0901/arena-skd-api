<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\TryoutPackage */
class TryoutPackageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $now = now();
        $isOpenNow = ($this->start_at === null || $now->greaterThanOrEqualTo($this->start_at))
            && ($this->end_at === null || $now->lessThanOrEqualTo($this->end_at));

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'duration_minutes' => $this->duration_minutes,
            'is_free' => $this->is_free,
            'price' => $this->price,
            'is_active' => $this->is_active,
            'is_accessible' => $this->is_free || ($user !== null && $user->is_premium),
            'is_open_now' => $isOpenNow,
            'published_questions_count' => $this->whenCounted('publishedQuestions'),
            'start_at' => $this->start_at?->toIso8601String(),
            'end_at' => $this->end_at?->toIso8601String(),
        ];
    }
}
