<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan data mahasiswa + Fitur Pencarian (Search)
    public function index(Request $request)
    {
        $search = $request->search;

        $mahasiswa = Mahasiswa::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('nim', 'like', "%{$search}%")
                         ->orWhere('prodi', 'like', "%{$search}%");
        })->get();

        return view('mahasiswa.index', compact('mahasiswa', 'search'));
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with('mataKuliah.dosen')->findOrFail($id);
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'semester' => $request->semester,
            'email' => $request->email,
            'status' => 'aktif'
        ]);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    // FITUR BARU: Halaman Edit Mahasiswa
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // FITUR BARU: Simpan Perubahan Mahasiswa
    public function update(Request $request, $id)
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

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // FITUR BARU: Hapus Mahasiswa
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    // Form Dropdown Ambil Mata Kuliah (KRS)
    public function createKrs()
    {
        $mahasiswas = Mahasiswa::all();
        $matkuls = MataKuliah::with('dosen')->get();

        return view('mahasiswa.enroll', compact('mahasiswas', 'matkuls'));
    }

    // Simpan Pengambilan Mata Kuliah
    public function storeKrs(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($request->mahasiswa_id);
        $mahasiswa->mataKuliah()->syncWithoutDetaching([$request->mata_kuliah_id]);

        return redirect('/mahasiswa/' . $mahasiswa->id)->with('success', 'Mata kuliah berhasil ditambahkan ke KRS!');
    }
}