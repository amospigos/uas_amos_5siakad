@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')
@section('content')
<h4>Tambah Mahasiswa</h4>
<form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
    @csrf
    <div class="mb-3"><label>NIM</label><input type="text" name="nim" value="{{ old('nim') }}" class="form-control" required></div>
    <div class="mb-3"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control" required></div>
    <div class="mb-3"><label>Program Studi</label><input type="text" name="prodi" value="{{ old('prodi', 'Sistem Informasi') }}" class="form-control" required></div>
    <div class="mb-3"><label>Semester Aktif</label><input type="number" name="semester_aktif" value="{{ old('semester_aktif', 1) }}" class="form-control" required></div>
    <div class="mb-3"><label>Foto Profil (JPG/PNG, maks 2MB)</label><input type="file" name="foto_profil" class="form-control"></div>
    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
