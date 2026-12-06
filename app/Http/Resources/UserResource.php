<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'formasi_target' => $this->formasi_target,
            'xp_points' => $this->xp_points,
            'current_streak' => $this->current_streak,
            'last_activity_date' => $this->last_activity_date?->toDateString(),
            'league_tier' => $this->league_tier,
            'is_premium' => $this->is_premium,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
