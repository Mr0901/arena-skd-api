<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = QuestionReport::query()
            ->with(['user:id,name,email', 'question:id,tryout_package_id,category,sub_category,question_text,status']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $reports = $query
            ->orderByRaw("FIELD(status, 'open', 'resolved')")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $openCount = QuestionReport::query()->open()->count();
        $resolvedCount = QuestionReport::query()->where('status', 'resolved')->count();

        return view('admin.reports.index', compact('reports', 'openCount', 'resolvedCount'));
    }

    public function resolve(QuestionReport $report): RedirectResponse
    {
        $report->update(['status' => 'resolved']);

        return back()->with('success', 'Tiket laporan #'.$report->id.' ditandai selesai (Resolved).');
    }

    public function reopen(QuestionReport $report): RedirectResponse
    {
        $report->update(['status' => 'open']);

        return back()->with('success', 'Tiket laporan #'.$report->id.' dibuka kembali (Open).');
    }
}
