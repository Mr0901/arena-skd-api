<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreQuestionReportRequest;
use App\Http\Resources\QuestionReportResource;
use App\Models\Question;
use App\Models\QuestionReport;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class QuestionReportController extends Controller
{
    use ApiResponse;

    /**
     * Kirim laporan crowd-verification jika peserta menemukan kesalahan soal atau kunci jawaban.
     */
    public function store(StoreQuestionReportRequest $request, Question $question): JsonResponse
    {
        $report = QuestionReport::create([
            'user_id' => $request->user()->id,
            'question_id' => $question->id,
            'reason' => $request->validated('reason'),
            'status' => 'open',
        ]);

        return $this->successResponse(
            new QuestionReportResource($report),
            'Laporan soal berhasil dikirim dan akan ditinjau oleh tim QA.',
            201
        );
    }
}
