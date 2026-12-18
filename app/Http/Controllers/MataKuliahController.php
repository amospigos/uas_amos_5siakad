<?php

namespace App\Http\Controllers;

use App\Http\Requests\MataKuliahRequest;
use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $mataKuliah = MataKuliah::with('dosen')
            ->when($search, fn ($q) => $q->where('nama_mk', 'like', "%{$search}%")->orWhere('kode_mk', 'like', "%{$search}%"))
            ->paginate(10)
            ->withQueryString();

        return view('mata_kuliah.index', compact('mataKuliah', 'search'));
    }

    public function create()
    {
        $dosen = Dosen::all();
        return view('mata_kuliah.create', compact('dosen'));
    }

    public function store(MataKuliahRequest $request)
    {
        MataKuliah::create($request->validated());
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah)
    {
        $dosen = Dosen::all();
        return view('mata_kuliah.edit', compact('mataKuliah', 'dosen'));
    }

    public function update(MataKuliahRequest $request, MataKuliah $mataKuliah)
    {
        $mataKuliah->update($request->validated());
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $mataKuliah->delete();
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
