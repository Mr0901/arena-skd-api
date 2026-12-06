<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\ExamSession */
class ExamSessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $remainingSeconds = 0;
        if ($this->finished_at === null && $this->expires_at !== null) {
            $remainingSeconds = max(0, (int) now()->diffInSeconds($this->expires_at, false));
        }

        return [
            'id' => $this->id,
            'package_id' => $this->package_id,
            'session_type' => $this->session_type ?? 'package',
            'subtest_category' => $this->subtest_category,
            'package' => new TryoutPackageResource($this->whenLoaded('package')),
            'started_at' => $this->started_at?->toIso8601String(),
            'expires_at' => $this->expires_at?->toIso8601String(),
            'finished_at' => $this->finished_at?->toIso8601String(),
            'remaining_seconds' => $remainingSeconds,
            'score_twk' => $this->when($this->finished_at !== null, $this->score_twk),
            'score_tiu' => $this->when($this->finished_at !== null, $this->score_tiu),
            'score_tkp' => $this->when($this->finished_at !== null, $this->score_tkp),
            'total_score' => $this->when($this->finished_at !== null, $this->total_score),
            'is_passed' => $this->when($this->finished_at !== null, $this->is_passed),
        ];
    }
}
