<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    // Menampilkan semua data dosen + Fitur Pencarian (Search)
    public function index(Request $request)
    {
        $search = $request->search;

        $dosens = Dosen::with('mataKuliahs')
            ->when($search, function ($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                             ->orWhere('nip', 'like', "%{$search}%")
                             ->orWhere('prodi', 'like', "%{$search}%");
            })
            ->get();

        return view('dosen.index', compact('dosens', 'search'));
    }

    // Menampilkan detail dosen beserta daftar mata kuliah yang diampu
    public function show($id)
    {
        $dosen = Dosen::with('mataKuliahs')->findOrFail($id);
        return view('dosen.show', compact('dosen'));
    }
}