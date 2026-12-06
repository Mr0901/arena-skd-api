<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\QuestionReport;
use App\Models\TryoutPackage;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalParticipants = User::query()->where('role', 'user')->count();

        $publishedCounts = Question::query()
            ->published()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $publishedTwk = (int) ($publishedCounts['TWK'] ?? 0);
        $publishedTiu = (int) ($publishedCounts['TIU'] ?? 0);
        $publishedTkp = (int) ($publishedCounts['TKP'] ?? 0);
        $totalPublished = $publishedTwk + $publishedTiu + $publishedTkp;

        $openReportsCount = QuestionReport::query()->open()->count();
        $activePackagesCount = TryoutPackage::query()->active()->count();
        $completedSessionsCount = ExamSession::query()->whereNotNull('finished_at')->count();

        $recentOpenReports = QuestionReport::query()
            ->open()
            ->with(['user:id,name,email', 'question:id,category,sub_category,question_text'])
            ->latest()
            ->limit(5)
            ->get();

        $questionStatusCounts = Question::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact(
            'totalParticipants',
            'publishedTwk',
            'publishedTiu',
            'publishedTkp',
            'totalPublished',
            'openReportsCount',
            'activePackagesCount',
            'completedSessionsCount',
            'recentOpenReports',
            'questionStatusCounts'
        ));
    }
}
