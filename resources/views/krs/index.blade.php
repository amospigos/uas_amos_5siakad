@extends('layouts.app')
@section('title', 'KRS')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Kartu Rencana Studi (KRS) @if($ips !== null) <span class="badge bg-success">IPS: {{ number_format($ips, 2) }}</span> @endif</h4>
    <a href="{{ route('krs.create') }}" class="btn btn-primary">+ Ambil KRS</a>
</div>
<div class="card shadow-sm"><table class="table table-striped mb-0">
    <thead><tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Nilai</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($krs as $k)
    <tr>
        <td>{{ $k->mahasiswa->nama_lengkap }}</td>
        <td>{{ $k->mataKuliah->nama_mk }}</td>
        <td>{{ $k->mataKuliah->sks }}</td>
        <td>{{ $k->semester_tahun }}</td>
        <td>{{ $k->nilai ? $k->nilai->nilai_huruf . ' (' . $k->nilai->nilai_angka . ')' : 'Belum Dinilai' }}</td>
        <td>
            <form action="{{ route('krs.destroy', $k) }}" method="POST" onsubmit="return confirm('Batalkan KRS?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table></div>
@endsection
