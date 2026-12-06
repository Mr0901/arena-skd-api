<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExamSessionResource;
use App\Models\ExamSession;
use App\Models\TryoutPackage;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponse;

    /**
     * Ringkasan progres belajar peserta (XP, Daily Streak, League Tier, dan statistik SKD).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $completedQuery = ExamSession::query()
            ->where('user_id', $user->id)
            ->whereNotNull('finished_at');

        $totalCompleted = (clone $completedQuery)->count();
        $passedCount = (clone $completedQuery)->where('is_passed', true)->count();
        $bestScore = (int) ((clone $completedQuery)->max('total_score') ?? 0);
        $averageScore = round((float) ((clone $completedQuery)->avg('total_score') ?? 0), 1);

        $recentSessions = ExamSession::query()
            ->where('user_id', $user->id)
            ->whereNotNull('finished_at')
            ->with('package')
            ->latest('finished_at')
            ->limit(5)
            ->get();

        $activePackagesCount = TryoutPackage::query()->active()->count();

        return $this->successResponse([
            'progress' => [
                'xp_points' => $user->xp_points,
                'current_streak' => $user->current_streak,
                'last_activity_date' => $user->last_activity_date?->toDateString(),
                'league_tier' => $user->league_tier,
                'formasi_target' => $user->formasi_target,
                'is_premium' => $user->is_premium,
            ],
            'statistics' => [
                'total_sessions_completed' => $totalCompleted,
                'passed_sessions_count' => $passedCount,
                'best_total_score' => $bestScore,
                'average_total_score' => $averageScore,
                'active_packages_count' => $activePackagesCount,
            ],
            'recent_sessions' => ExamSessionResource::collection($recentSessions),
        ], 'Ringkasan dashboard berhasil diambil.');
    }
}
