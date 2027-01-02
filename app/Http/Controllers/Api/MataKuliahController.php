<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MataKuliah\StoreMataKuliahRequest;
use App\Http\Requests\MataKuliah\UpdateMataKuliahRequest;
use App\Http\Resources\MataKuliahResource;
use App\Models\MataKuliah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MataKuliahController extends Controller
{
    /**
     * Daftar mata kuliah dengan search, filter (dosen_id, sks), sorting, dan paginasi.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->query('search');
        $dosenId = $request->query('dosen_id');
        $sks = $request->query('sks');
        $perPage = max(1, min((int) $request->query('per_page', 10), 50));

        $allowedSorts = ['kode', 'nama', 'sks', 'created_at'];
        $sortBy = in_array($request->query('sort_by'), $allowedSorts, true)
            ? $request->query('sort_by')
            : 'kode';
        $sortDir = $request->query('sort_dir') === 'desc' ? 'desc' : 'asc';

        $query = MataKuliah::with('dosen')
            ->withCount('mahasiswas')
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%");
                });
            })
            ->when($dosenId, fn ($q, $dosenId) => $q->where('dosen_id', (int) $dosenId))
            ->when($sks, fn ($q, $sks) => $q->where('sks', (int) $sks))
            ->orderBy($sortBy, $sortDir);

        return MataKuliahResource::collection($query->paginate($perPage));
    }

    /**
     * Tambah mata kuliah (hanya admin).
     */
    public function store(StoreMataKuliahRequest $request): JsonResponse
    {
        $matkul = MataKuliah::create($request->validated());

        return response()->json([
            'message' => 'Mata kuliah berhasil ditambahkan.',
            'data' => new MataKuliahResource($matkul->load('dosen')->loadCount('mahasiswas')),
        ], 201);
    }

    /**
     * Detail mata kuliah. Daftar mahasiswa peserta hanya ditampilkan kepada admin (privasi / BOLA).
     */
    public function show(Request $request, MataKuliah $matkul): MataKuliahResource
    {
        $relations = $request->user()->isAdmin() ? ['dosen', 'mahasiswas'] : ['dosen'];

        return new MataKuliahResource($matkul->load($relations)->loadCount('mahasiswas'));
    }

    /**
     * Perbarui mata kuliah (hanya admin).
     */
    public function update(UpdateMataKuliahRequest $request, MataKuliah $matkul): JsonResponse
    {
        $matkul->update($request->validated());

        return response()->json([
            'message' => 'Mata kuliah berhasil diperbarui.',
            'data' => new MataKuliahResource($matkul->fresh()->load('dosen')->loadCount('mahasiswas')),
        ]);
    }

    /**
     * Hapus mata kuliah (hanya admin).
     */
    public function destroy(MataKuliah $matkul): JsonResponse
    {
        $matkul->delete();

        return response()->json([
            'message' => 'Mata kuliah berhasil dihapus.',
        ]);
    }
}
