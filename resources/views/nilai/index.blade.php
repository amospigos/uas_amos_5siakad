@extends('layouts.app')
@section('title', 'Input Nilai')
@section('content')
<h4>Input Nilai Mahasiswa</h4>
<div class="card shadow-sm"><table class="table table-striped mb-0">
    <thead><tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>Nilai Saat Ini</th><th>Input Nilai (0-100)</th></tr></thead>
    <tbody>
    @foreach($krs as $k)
    <tr>
        <td>{{ $k->mahasiswa->nama_lengkap }} ({{ $k->mahasiswa->nim }})</td>
        <td>{{ $k->mataKuliah->nama_mk }}</td>
        <td>{{ $k->nilai ? $k->nilai->nilai_angka . ' (' . $k->nilai->nilai_huruf . ')' : '-' }}</td>
        <td>
            <form action="{{ route('nilai.store') }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="krs_id" value="{{ $k->id }}">
                <input type="number" name="nilai_angka" step="0.01" min="0" max="100" value="{{ $k->nilai?->nilai_angka }}" class="form-control form-control-sm" style="width:100px" required>
                <button class="btn btn-sm btn-primary">Simpan</button>
            </form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table></div>
@endsection
