<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Krs\StoreKrsRequest;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class KrsController extends Controller
{
    /**
     * Daftar KRS. Admin dapat melihat semua (atau filter mahasiswa_id).
     * User biasa hanya dapat melihat KRS miliknya sendiri (cegah IDOR/BOLA).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $mahasiswaId = $request->query('mahasiswa_id');

        $query = Mahasiswa::with('mataKuliah.dosen')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($user->isAdmin() && $mahasiswaId, fn ($q) => $q->where('id', (int) $mahasiswaId))
            ->orderBy('nama');

        return MahasiswaResource::collection($query->get());
    }

    /**
     * Tambah mata kuliah ke KRS mahasiswa (Admin atau pemilik mahasiswa - cegah IDOR/BOLA).
     */
    public function store(StoreKrsRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $mahasiswa = Mahasiswa::findOrFail($validated['mahasiswa_id']);

        Gate::authorize('manageKrs', $mahasiswa);

        $mahasiswa->mataKuliah()->syncWithoutDetaching([$validated['mata_kuliah_id']]);

        return response()->json([
            'message' => 'Mata kuliah berhasil ditambahkan ke KRS.',
            'data' => new MahasiswaResource($mahasiswa->fresh()->load('mataKuliah.dosen')),
        ], 201);
    }

    /**
     * Hapus mata kuliah dari KRS mahasiswa via URL parameter (Admin atau pemilik mahasiswa - cegah IDOR/BOLA).
     */
    public function destroy(Mahasiswa $mahasiswa, MataKuliah $mataKuliah): JsonResponse
    {
        Gate::authorize('manageKrs', $mahasiswa);

        $mahasiswa->mataKuliah()->detach($mataKuliah->id);

        return response()->json([
            'message' => 'Mata kuliah berhasil dihapus dari KRS.',
            'data' => new MahasiswaResource($mahasiswa->fresh()->load('mataKuliah.dosen')),
        ]);
    }

    /**
     * Hapus mata kuliah dari KRS via body/query { mahasiswa_id, mata_kuliah_id } (alternatif DELETE /api/krs).
     */
    public function destroyByPayload(StoreKrsRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $mahasiswa = Mahasiswa::findOrFail($validated['mahasiswa_id']);

        Gate::authorize('manageKrs', $mahasiswa);

        $mahasiswa->mataKuliah()->detach($validated['mata_kuliah_id']);

        return response()->json([
            'message' => 'Mata kuliah berhasil dihapus dari KRS.',
            'data' => new MahasiswaResource($mahasiswa->fresh()->load('mataKuliah.dosen')),
        ]);
    }
}
