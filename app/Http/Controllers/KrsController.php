<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KrsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Krs::with(['mahasiswa', 'mataKuliah', 'nilai']);
        if ($user->role === 'mahasiswa' && $user->mahasiswa) {
            $query->where('mahasiswa_id', $user->mahasiswa->id);
        }
        $krs = $query->latest()->paginate(15);
        $ips = ($user->role === 'mahasiswa' && $user->mahasiswa)
            ? $user->mahasiswa->hitungIps('2026/2027 Gasal')
            : null;

        return view('krs.index', compact('krs', 'ips'));
    }

    public function create()
    {
        $user = Auth::user();
        $mahasiswa = $user->role === 'mahasiswa'
            ? Mahasiswa::where('user_id', $user->id)->get()
            : Mahasiswa::all();
        $mataKuliah = MataKuliah::with('dosen')->get();
        return view('krs.create', compact('mahasiswa', 'mataKuliah'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'semester_tahun' => 'required|string|max:20',
        ]);

        return DB::transaction(function () use ($data) {
            // Rule 1: Cek duplikasi mata kuliah pada semester yang sama
            $exists = Krs::where('mahasiswa_id', $data['mahasiswa_id'])
                ->where('mata_kuliah_id', $data['mata_kuliah_id'])
                ->where('semester_tahun', $data['semester_tahun'])
                ->exists();

            if ($exists) {
                return back()->with('error', 'Mata kuliah yang sama tidak boleh diambil dua kali dalam satu semester.');
            }

            // Rule 2: Maksimal 24 SKS per semester
            $currentSks = Krs::where('mahasiswa_id', $data['mahasiswa_id'])
                ->where('semester_tahun', $data['semester_tahun'])
                ->join('mata_kuliah', 'krs.mata_kuliah_id', '=', 'mata_kuliah.id')
                ->sum('mata_kuliah.sks');

            $mk = MataKuliah::findOrFail($data['mata_kuliah_id']);
            if (($currentSks + $mk->sks) > 24) {
                return back()->with('error', "Gagal mengambil KRS! Total SKS melebihi batas maksimal 24 SKS (saat ini: {$currentSks} SKS).");
            }

            Krs::create($data);
            return redirect()->route('krs.index')->with('success', 'KRS berhasil diambil.');
        });
    }

    public function destroy(Krs $kr)
    {
        $kr->delete();
        return redirect()->route('krs.index')->with('success', 'KRS berhasil dihapus.');
    }
}
