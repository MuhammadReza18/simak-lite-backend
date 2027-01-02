<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\StoreDosenRequest;
use App\Http\Requests\Dosen\UpdateDosenRequest;
use App\Http\Resources\DosenResource;
use App\Models\Dosen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DosenController extends Controller
{
    /**
     * Daftar dosen dengan search, filter prodi, sorting, dan paginasi.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->query('search');
        $prodi = $request->query('prodi');
        $perPage = max(1, min((int) $request->query('per_page', 10), 50));

        $allowedSorts = ['nip', 'nama', 'prodi', 'created_at'];
        $sortBy = in_array($request->query('sort_by'), $allowedSorts, true)
            ? $request->query('sort_by')
            : 'nama';
        $sortDir = $request->query('sort_dir') === 'desc' ? 'desc' : 'asc';

        $query = Dosen::with('mataKuliahs')
            ->withCount('mataKuliahs')
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%")
                        ->orWhere('prodi', 'like', "%{$search}%");
                });
            })
            ->when($prodi, fn ($q, $prodi) => $q->where('prodi', $prodi))
            ->orderBy($sortBy, $sortDir);

        return DosenResource::collection($query->paginate($perPage));
    }

    /**
     * Tambah data dosen (hanya admin).
     */
    public function store(StoreDosenRequest $request): JsonResponse
    {
        $dosen = Dosen::create($request->validated());

        return response()->json([
            'message' => 'Data dosen berhasil ditambahkan.',
            'data' => new DosenResource($dosen->load('mataKuliahs')->loadCount('mataKuliahs')),
        ], 201);
    }

    /**
     * Detail dosen beserta mata kuliah yang diampu.
     */
    public function show(Dosen $dosen): DosenResource
    {
        return new DosenResource($dosen->load('mataKuliahs')->loadCount('mataKuliahs'));
    }

    /**
     * Perbarui data dosen (hanya admin).
     */
    public function update(UpdateDosenRequest $request, Dosen $dosen): JsonResponse
    {
        $dosen->update($request->validated());

        return response()->json([
            'message' => 'Data dosen berhasil diperbarui.',
            'data' => new DosenResource($dosen->fresh()->load('mataKuliahs')->loadCount('mataKuliahs')),
        ]);
    }

    /**
     * Hapus data dosen (hanya admin).
     */
    public function destroy(Dosen $dosen): JsonResponse
    {
        $dosen->delete();

        return response()->json([
            'message' => 'Data dosen berhasil dihapus.',
        ]);
    }
}
