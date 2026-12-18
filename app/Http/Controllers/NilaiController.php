<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $krs = Krs::with(['mahasiswa', 'mataKuliah', 'nilai'])->latest()->paginate(15);
        return view('nilai.index', compact('krs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'krs_id' => 'required|exists:krs,id',
            'nilai_angka' => 'required|numeric|min:0|max:100',
        ]);

        $konversi = Nilai::konversiNilai((float) $data['nilai_angka']);

        Nilai::updateOrCreate(
            ['krs_id' => $data['krs_id']],
            [
                'nilai_angka' => $data['nilai_angka'],
                'nilai_huruf' => $konversi['huruf'],
                'bobot' => $konversi['bobot'],
            ]
        );

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil disimpan dan IPS diperbarui otomatis.');
    }
}
