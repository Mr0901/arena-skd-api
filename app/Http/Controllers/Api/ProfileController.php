<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\DeleteAccountRequest;
use App\Http\Requests\Api\UpdateFormasiRequest;
use App\Http\Requests\Api\UpdatePasswordRequest;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    use ApiResponse;

    /**
     * Ambil profil lengkap peserta yang sedang login.
     */
    public function show(Request $request): JsonResponse
    {
        return $this->successResponse(
            new UserResource($request->user()),
            'Data profil berhasil diambil.'
        );
    }

    /**
     * Perbarui profil peserta (nama lengkap dan/atau target formasi).
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if (! empty($validated)) {
            $user->update($validated);
        }

        return $this->successResponse(
            new UserResource($user->fresh()),
            'Profil berhasil diperbarui.'
        );
    }

    /**
     * Perbarui kata sandi peserta yang sedang login.
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        return $this->successResponse(null, 'Kata sandi berhasil diperbarui.');
    }

    /**
     * Perbarui target formasi SKD peserta (umum, cumlaude, atau disabilitas).
     */
    public function updateFormasi(UpdateFormasiRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update([
            'formasi_target' => $request->validated('formasi_target'),
        ]);

        return $this->successResponse(
            new UserResource($user->fresh()),
            'Target formasi berhasil diperbarui.'
        );
    }

    /**
     * Hapus akun peserta secara permanen (kepatuhan kebijakan Google Play Store).
     */
    public function destroy(DeleteAccountRequest $request): JsonResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->questionReports()->delete();
            $user->examSessions()->delete();
            $user->forceDelete();
        });

        return $this->successResponse(
            null,
            'Akun beserta seluruh data terkait telah dihapus secara permanen.'
        );
    }
}
