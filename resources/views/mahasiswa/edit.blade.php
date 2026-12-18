@extends('layouts.app')
@section('title', 'Edit Mahasiswa')
@section('content')
<h4>Edit Mahasiswa</h4>
<form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
    @csrf @method('PUT')
    <div class="mb-3"><label>NIM</label><input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" class="form-control" required></div>
    <div class="mb-3"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $mahasiswa->nama_lengkap) }}" class="form-control" required></div>
    <div class="mb-3"><label>Program Studi</label><input type="text" name="prodi" value="{{ old('prodi', $mahasiswa->prodi) }}" class="form-control" required></div>
    <div class="mb-3"><label>Semester Aktif</label><input type="number" name="semester_aktif" value="{{ old('semester_aktif', $mahasiswa->semester_aktif) }}" class="form-control" required></div>
    <div class="mb-3"><label>Ganti Foto Profil (opsional)</label><input type="file" name="foto_profil" class="form-control"></div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
