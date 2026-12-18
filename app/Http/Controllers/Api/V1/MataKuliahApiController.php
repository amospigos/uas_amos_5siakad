<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MataKuliahResource;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahApiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $items = MataKuliah::with('dosen')
            ->when($search, fn ($q) => $q->where('nama_mk', 'like', "%{$search}%")->orWhere('kode_mk', 'like', "%{$search}%"))
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar mata kuliah berhasil diambil.',
            'data' => MataKuliahResource::collection($items),
        ], 200);
    }

    public function show($id)
    {
        $mk = MataKuliah::with('dosen')->find($id);
        if (!$mk) {
            return response()->json(['success' => false, 'message' => 'Mata kuliah tidak ditemukan.', 'data' => null], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Detail mata kuliah.',
            'data' => new MataKuliahResource($mk),
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_mk' => 'required|string|max:15|unique:mata_kuliah,kode_mk',
            'nama_mk' => 'required|string|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'dosen_id' => 'nullable|exists:dosen,id',
        ]);

        $mk = MataKuliah::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Mata kuliah berhasil dibuat.',
            'data' => new MataKuliahResource($mk),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $mk = MataKuliah::find($id);
        if (!$mk) {
            return response()->json(['success' => false, 'message' => 'Mata kuliah tidak ditemukan.', 'data' => null], 404);
        }
        $data = $request->validate([
            'kode_mk' => 'sometimes|string|max:15|unique:mata_kuliah,kode_mk,' . $id,
            'nama_mk' => 'sometimes|string|max:100',
            'sks' => 'sometimes|integer|min:1|max:6',
            'semester' => 'sometimes|integer|min:1|max:8',
        ]);
        $mk->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Mata kuliah berhasil diperbarui.',
            'data' => new MataKuliahResource($mk),
        ], 200);
    }

    public function destroy($id)
    {
        $mk = MataKuliah::find($id);
        if (!$mk) {
            return response()->json(['success' => false, 'message' => 'Mata kuliah tidak ditemukan.', 'data' => null], 404);
        }
        $mk->delete();
        return response()->json([
            'success' => true,
            'message' => 'Mata kuliah berhasil dihapus.',
            'data' => null,
        ], 200);
    }
}
