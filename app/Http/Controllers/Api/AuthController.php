<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Registrasi akun peserta baru Arena SKD.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'user',
            'formasi_target' => $validated['formasi_target'] ?? 'umum',
            'xp_points' => 0,
            'current_streak' => 0,
            'league_tier' => 'perunggu',
            'is_premium' => false,
        ]);

        $token = $user->createToken($validated['device_name'] ?? 'flutter-app')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ], 'Registrasi berhasil. Selamat datang di Arena SKD!', 201);
    }

    /**
     * Login menggunakan email dan password serta menerbitkan token Sanctum.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()->where('email', $validated['email'])->first();

        if ($user === null || $user->password === null || ! Hash::check($validated['password'], $user->password)) {
            return $this->errorResponse(
                'Email atau kata sandi tidak valid.',
                401,
                ['email' => ['Kredensial yang diberikan tidak cocok.']]
            );
        }

        $token = $user->createToken($validated['device_name'] ?? 'flutter-app')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ], 'Login berhasil.');
    }

    /**
     * Logout dan mencabut token Sanctum yang sedang aktif.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return $this->successResponse(null, 'Logout berhasil. Token akses telah dicabut.');
    }
}
