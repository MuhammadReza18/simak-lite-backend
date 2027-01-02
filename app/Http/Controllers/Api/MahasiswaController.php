<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreMahasiswaRequest;
use App\Http\Requests\Mahasiswa\UpdateMahasiswaRequest;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class MahasiswaController extends Controller
{
    /**
     * Daftar mahasiswa (Admin: semua data, User: hanya profil miliknya sendiri - cegah IDOR/BOLA).
     * Mendukung search, filter (prodi, status, semester), sorting, dan paginasi.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $search = $request->query('search');
        $prodi = $request->query('prodi');
        $status = $request->query('status');
        $semester = $request->query('semester');
        $perPage = max(1, min((int) $request->query('per_page', 10), 50));

        $allowedSorts = ['nim', 'nama', 'prodi', 'semester', 'status', 'created_at'];
        $sortBy = in_array($request->query('sort_by'), $allowedSorts, true)
            ? $request->query('sort_by')
            : 'created_at';
        $sortDir = $request->query('sort_dir') === 'asc' ? 'asc' : 'desc';

        $query = Mahasiswa::with('mataKuliah.dosen')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('prodi', 'like', "%{$search}%");
                });
            })
            ->when($prodi, fn ($q, $prodi) => $q->where('prodi', $prodi))
            ->when($status, fn ($q, $status) => $q->where('status', $status))
            ->when($semester, fn ($q, $semester) => $q->where('semester', (int) $semester))
            ->orderBy($sortBy, $sortDir);

        return MahasiswaResource::collection($query->paginate($perPage));
    }

    /**
     * Tambah data mahasiswa (hanya admin).
     */
    public function store(StoreMahasiswaRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? 'aktif';

        $mahasiswa = Mahasiswa::create($data);

        return response()->json([
            'message' => 'Data mahasiswa berhasil ditambahkan.',
            'data' => new MahasiswaResource($mahasiswa->load('mataKuliah.dosen')),
        ], 201);
    }

    /**
     * Detail mahasiswa (Admin atau pemilik data - cegah IDOR/BOLA).
     */
    public function show(Mahasiswa $mahasiswa): MahasiswaResource
    {
        Gate::authorize('view', $mahasiswa);

        return new MahasiswaResource($mahasiswa->load('mataKuliah.dosen'));
    }

    /**
     * Perbarui data mahasiswa (Admin: semua field valid; User: hanya field profil miliknya).
     */
    public function update(UpdateMahasiswaRequest $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $validated = $request->validated();

        if (! $request->user()->isAdmin()) {
            // User biasa tidak boleh mengubah user_id, nim, atau status akademik
            $validated = collect($validated)->only(['nama', 'prodi', 'semester', 'email'])->all();
        }

        $mahasiswa->update($validated);

        return response()->json([
            'message' => 'Data mahasiswa berhasil diperbarui.',
            'data' => new MahasiswaResource($mahasiswa->fresh()->load('mataKuliah.dosen')),
        ]);
    }

    /**
     * Hapus data mahasiswa (hanya admin).
     */
    public function destroy(Mahasiswa $mahasiswa): JsonResponse
    {
        Gate::authorize('delete', $mahasiswa);

        $mahasiswa->delete();

        return response()->json([
            'message' => 'Data mahasiswa berhasil dihapus.',
        ]);
    }
}
