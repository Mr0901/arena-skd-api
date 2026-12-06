<?php

namespace App\Services;

use App\Models\ExamSession;
use App\Models\User;
use Illuminate\Support\Carbon;

class GamificationService
{
    /**
     * Ambang batas XP untuk masing-masing kasta liga mingguan.
     *
     * @var array<string, int>
     */
    private const LEAGUE_THRESHOLDS = [
        'garuda' => 5000,
        'berlian' => 2500,
        'emas' => 1000,
        'perak' => 300,
        'perunggu' => 0,
    ];

    /**
     * Hitung perolehan XP, perbarui Daily Streak, dan mutakhirkan kasta liga pengguna
     * setelah menyelesaikan sesi ujian.
     *
     * @return array{xp_earned: int, total_xp: int, current_streak: int, league_tier: string}
     */
    public function recordExamCompletion(User $user, ExamSession $session): array
    {
        $xpEarned = $this->calculateSessionXp($session);
        $newXpPoints = $user->xp_points + $xpEarned;
        $newStreak = $this->resolveUpdatedStreak($user->last_activity_date, $user->current_streak);
        $newTier = $this->resolveLeagueTier($newXpPoints);

        $user->forceFill([
            'xp_points' => $newXpPoints,
            'current_streak' => $newStreak,
            'last_activity_date' => now()->toDateString(),
            'league_tier' => $newTier,
        ])->save();

        return [
            'xp_earned' => $xpEarned,
            'total_xp' => $newXpPoints,
            'current_streak' => $newStreak,
            'league_tier' => $newTier,
        ];
    }

    /**
     * Hitung XP dari partisipasi ujian, akumulasi skor, dan bonus kelulusan passing grade.
     */
    public function calculateSessionXp(ExamSession $session): int
    {
        $baseXp = 25;
        $scoreBonus = intdiv($session->total_score, 10);
        $passingBonus = $session->is_passed ? 50 : 0;

        return $baseXp + $scoreBonus + $passingBonus;
    }

    /**
     * Tentukan nilai Daily Streak berdasarkan aktivitas terakhir (WIB / APP_TIMEZONE).
     */
    public function resolveUpdatedStreak(mixed $lastActivityDate, int $currentStreak): int
    {
        if ($lastActivityDate === null) {
            return 1;
        }

        $lastDate = $lastActivityDate instanceof Carbon
            ? $lastActivityDate->copy()->startOfDay()
            : Carbon::parse((string) $lastActivityDate)->startOfDay();

        $today = now()->startOfDay();

        if ($lastDate->equalTo($today)) {
            return max($currentStreak, 1);
        }

        if ($lastDate->equalTo($today->copy()->subDay())) {
            return $currentStreak + 1;
        }

        return 1;
    }

    /**
     * Tentukan tier liga mingguan berdasarkan total XP pengguna.
     */
    public function resolveLeagueTier(int $xpPoints): string
    {
        foreach (self::LEAGUE_THRESHOLDS as $tier => $minimumXp) {
            if ($xpPoints >= $minimumXp) {
                return $tier;
            }
        }

        return 'perunggu';
    }
}
