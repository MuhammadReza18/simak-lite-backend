<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Registrasi akun baru.
     * Role selalu dipaksa menjadi 'user' untuk mencegah privilege escalation (Mass Assignment).
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated) {
            $user = new User([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);
            $user->role = 'user';
            $user->save();

            // Jika user menyertakan NIM saat registrasi, otomatis buat profil mahasiswa miliknya
            if (! empty($validated['nim'])) {
                Mahasiswa::create([
                    'user_id' => $user->id,
                    'nim' => $validated['nim'],
                    'nama' => $validated['name'],
                    'prodi' => $validated['prodi'] ?? 'Teknik Informatika',
                    'semester' => $validated['semester'] ?? 1,
                    'email' => $validated['email'],
                    'status' => 'aktif',
                ]);
            }

            return $user;
        });

        $user->load('mahasiswa');
        $token = $user->createToken('simak-lite-token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'data' => new UserResource($user),
        ], 201);
    }

    /**
     * Login dan terbitkan Bearer Token Laravel Sanctum.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $user = User::with('mahasiswa')->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password tidak sesuai.',
            ], 401);
        }

        $token = $user->createToken('simak-lite-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'data' => new UserResource($user),
        ]);
    }

    /**
     * Detail akun yang sedang login.
     */
    public function me(Request $request): UserResource
    {
        $user = $request->user()->load('mahasiswa.mataKuliah.dosen');

        return new UserResource($user);
    }

    /**
     * Logout dan cabut (revoke) token Sanctum saat ini.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logout berhasil. Token telah dicabut.',
        ]);
    }
}
