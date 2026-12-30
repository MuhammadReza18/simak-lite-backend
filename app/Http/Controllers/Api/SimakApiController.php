<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class SimakApiController extends Controller
{
    // 1. Statistik Dashboard
    public function dashboard()
    {
        return response()->json([
            'jumlahMahasiswa' => Mahasiswa::count(),
            'jumlahDosen' => Dosen::count(),
            'jumlahMataKuliah' => MataKuliah::count(),
        ]);
    }

    // 2. Daftar Mahasiswa + Search
    public function getMahasiswa(Request $request)
    {
        $search = $request->search;

        $mahasiswa = Mahasiswa::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('nim', 'like', "%{$search}%")
                         ->orWhere('prodi', 'like', "%{$search}%");
        })->get();

        return response()->json($mahasiswa);
    }

    // 3. Detail Mahasiswa + Matkul & Dosen Pengampu
    public function showMahasiswa($id)
    {
        $mahasiswa = Mahasiswa::with('mataKuliah.dosen')->findOrFail($id);
        return response()->json($mahasiswa);
    }

    // 4. Tambah Mahasiswa
    public function storeMahasiswa(Request $request)
    {
        $mahasiswa = Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'semester' => $request->semester,
            'email' => $request->email,
            'status' => 'aktif',
        ]);

        return response()->json([
            'message' => 'Data mahasiswa berhasil ditambahkan!',
            'data' => $mahasiswa
        ], 201);
    }

    // 5. Update Mahasiswa
    public function updateMahasiswa(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'semester' => $request->semester,
            'email' => $request->email,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Data mahasiswa berhasil diperbarui!',
            'data' => $mahasiswa
        ]);
    }

    // 6. Hapus Mahasiswa
    public function destroyMahasiswa($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return response()->json(['message' => 'Data mahasiswa berhasil dihapus!']);
    }

    // 7. Daftar Dosen + Search
    public function getDosen(Request $request)
    {
        $search = $request->search;

        $dosens = Dosen::with('mataKuliahs')
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                             ->orWhere('nip', 'like', "%{$search}%")
                             ->orWhere('prodi', 'like', "%{$search}%");
            })->get();

        return response()->json($dosens);
    }

    // 8. Detail Dosen
    public function showDosen($id)
    {
        $dosen = Dosen::with('mataKuliahs')->findOrFail($id);
        return response()->json($dosen);
    }

    // 9. Daftar Mata Kuliah + Dosen
    public function getMatkul()
    {
        $matkuls = MataKuliah::with('dosen')->get();
        return response()->json($matkuls);
    }

    // 10. Tambah Mata Kuliah
    public function storeMatkul(Request $request)
    {
        $matkul = MataKuliah::create($request->all());
        return response()->json([
            'message' => 'Mata kuliah berhasil ditambahkan!',
            'data' => $matkul
        ], 201);
    }

    // 11. Detail Mata Kuliah
    public function showMatkul($id)
    {
        $matkul = MataKuliah::with(['dosen', 'mahasiswas'])->findOrFail($id);
        return response()->json($matkul);
    }

    // 12. Simpan KRS (Ambil Mata Kuliah)
    public function storeKrs(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($request->mahasiswa_id);
        $mahasiswa->mataKuliah()->syncWithoutDetaching([$request->mata_kuliah_id]);

        return response()->json([
            'message' => 'Mata kuliah berhasil ditambahkan ke KRS!'
        ]);
    }
}