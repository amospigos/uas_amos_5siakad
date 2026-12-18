@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Mahasiswa</h4>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<form class="row g-2 mb-3">
    <div class="col-auto"><input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari NIM / Nama..."></div>
    <div class="col-auto"><button class="btn btn-secondary">Cari</button></div>
</form>
<div class="card shadow-sm"><table class="table table-hover mb-0">
    <thead><tr><th>Foto</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Semester</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($mahasiswa as $m)
    <tr>
        <td>@if($m->foto_profil)<img src="{{ asset('storage/' . $m->foto_profil) }}" width="40" class="rounded">@else - @endif</td>
        <td>{{ $m->nim }}</td>
        <td>{{ $m->nama_lengkap }}</td>
        <td>{{ $m->prodi }}</td>
        <td>{{ $m->semester_aktif }}</td>
        <td>
            <a href="{{ route('mahasiswa.show', $m) }}" class="btn btn-sm btn-info text-white">Detail</a>
            <a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('mahasiswa.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table></div>
<div class="mt-3">{{ $mahasiswa->links() }}</div>
@endsection
