@extends('layouts.app')
@section('title', 'Mata Kuliah')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Mata Kuliah</h4>
    <a href="{{ route('mata-kuliah.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="card shadow-sm"><table class="table table-striped mb-0">
    <thead><tr><th>Kode</th><th>Nama MK</th><th>SKS</th><th>Semester</th><th>Dosen</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($mataKuliah as $mk)
    <tr>
        <td>{{ $mk->kode_mk }}</td>
        <td>{{ $mk->nama_mk }}</td>
        <td>{{ $mk->sks }}</td>
        <td>{{ $mk->semester }}</td>
        <td>{{ $mk->dosen?->nama_lengkap ?? '-' }}</td>
        <td>
            <a href="{{ route('mata-kuliah.edit', $mk) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('mata-kuliah.destroy', $mk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table></div>
<div class="mt-3">{{ $mataKuliah->links() }}</div>
@endsection
