@extends('layouts.app')
@section('title', 'Tambah Mata Kuliah')
@section('content')
<h4>Tambah Mata Kuliah</h4>
<form action="{{ route('mata-kuliah.store') }}" method="POST" class="card p-4 shadow-sm">
    @csrf
    <div class="mb-3"><label>Kode MK</label><input type="text" name="kode_mk" class="form-control" required></div>
    <div class="mb-3"><label>Nama MK</label><input type="text" name="nama_mk" class="form-control" required></div>
    <div class="mb-3"><label>SKS</label><input type="number" name="sks" class="form-control" min="1" max="6" required></div>
    <div class="mb-3"><label>Semester</label><input type="number" name="semester" class="form-control" min="1" max="8" required></div>
    <div class="mb-3"><label>Dosen</label>
        <select name="dosen_id" class="form-select">
            <option value="">-- Pilih Dosen --</option>
            @foreach($dosen as $d)<option value="{{ $d->id }}">{{ $d->nama_lengkap }}</option>@endforeach
        </select>
    </div>
    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
