<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KrsApiController extends Controller
{
    public function ambilKrs(Request $request)
    {
        $data = $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'semester_tahun' => 'required|string|max:20',
        ]);

        return DB::transaction(function () use ($data) {
            $exists = Krs::where('mahasiswa_id', $data['mahasiswa_id'])
                ->where('mata_kuliah_id', $data['mata_kuliah_id'])
                ->where('semester_tahun', $data['semester_tahun'])
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mata kuliah sudah diambil pada semester ini.',
                    'data' => null,
                ], 422);
            }

            $currentSks = Krs::where('mahasiswa_id', $data['mahasiswa_id'])
                ->where('semester_tahun', $data['semester_tahun'])
                ->join('mata_kuliah', 'krs.mata_kuliah_id', '=', 'mata_kuliah.id')
                ->sum('mata_kuliah.sks');

            $mk = MataKuliah::findOrFail($data['mata_kuliah_id']);
            if (($currentSks + $mk->sks) > 24) {
                return response()->json([
                    'success' => false,
                    'message' => "Total SKS melebihi 24 SKS (saat ini: {$currentSks} SKS).",
                    'data' => null,
                ], 422);
            }

            $krs = Krs::create($data);
            return response()->json([
                'success' => true,
                'message' => 'KRS berhasil diambil.',
                'data' => $krs,
            ], 201);
        });
    }

    public function hitungIps($mahasiswaId)
    {
        $mhs = Mahasiswa::find($mahasiswaId);
        if (!$mhs) {
            return response()->json(['success' => false, 'message' => 'Mahasiswa tidak ditemukan.', 'data' => null], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'IPS berhasil dihitung.',
            'data' => [
                'nim' => $mhs->nim,
                'nama' => $mhs->nama_lengkap,
                'ips' => $mhs->hitungIps('2026/2027 Gasal'),
            ],
        ], 200);
    }
}
