<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return response()->json([
                'data' => [
                    'role' => $user->role,
                    'jumlahMahasiswa' => Mahasiswa::count(),
                    'jumlahMahasiswaAktif' => Mahasiswa::where('status', 'aktif')->count(),
                    'jumlahDosen' => Dosen::count(),
                    'jumlahMataKuliah' => MataKuliah::count(),
                ],
            ]);
        }

        $mahasiswa = $user->mahasiswa()->with('mataKuliah')->first();

        return response()->json([
            'data' => [
                'role' => $user->role,
                'jumlahMahasiswa' => $mahasiswa ? 1 : 0,
                'jumlahDosen' => Dosen::count(),
                'jumlahMataKuliah' => MataKuliah::count(),
                'jumlahMatkulDiambil' => $mahasiswa ? $mahasiswa->mataKuliah->count() : 0,
                'totalSksDiambil' => $mahasiswa ? $mahasiswa->mataKuliah->sum('sks') : 0,
            ],
        ]);
    }
}
