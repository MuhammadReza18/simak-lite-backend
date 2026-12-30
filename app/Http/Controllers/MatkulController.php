<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    public function create()
    {
        // Ambil data dosen untuk dropdown form relasi
        $dosens = Dosen::all();
        return view('matkul.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        MataKuliah::create($request->all());
        return redirect('/dosen');
    }

    // Menampilkan detail Mata Kuliah (beserta Dosen Pengampu & Mahasiswa terdaftar)
    public function show($id)
    {
        // Eager Loading relasi dosen dan mahasiswas
        $matkul = MataKuliah::with(['dosen', 'mahasiswas'])->findOrFail($id);
        
        return view('matkul.show', compact('matkul'));
    }
}