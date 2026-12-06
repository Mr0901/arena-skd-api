<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TryoutPackageResource;
use App\Models\TryoutPackage;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TryoutPackageController extends Controller
{
    use ApiResponse;

    /**
     * Daftar paket tryout yang aktif beserta jumlah soal berstatus published.
     */
    public function index(Request $request): JsonResponse
    {
        $query = TryoutPackage::query()
            ->active()
            ->withCount('publishedQuestions');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->has('is_free')) {
            $query->where('is_free', $request->boolean('is_free'));
        }

        $packages = $query->orderByDesc('is_free')->orderBy('id')->get();

        return $this->successResponse(
            TryoutPackageResource::collection($packages),
            'Daftar paket tryout berhasil diambil.'
        );
    }

    /**
     * Detail paket tryout tertentu.
     */
    public function show(TryoutPackage $package): JsonResponse
    {
        if (! $package->is_active) {
            return $this->errorResponse('Paket tryout tidak tersedia.', 404);
        }

        $package->loadCount('publishedQuestions');

        return $this->successResponse(
            new TryoutPackageResource($package),
            'Detail paket tryout berhasil diambil.'
        );
    }
}
