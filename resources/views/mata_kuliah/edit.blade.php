@extends('layouts.app')
@section('title', 'Edit Mata Kuliah')
@section('content')
<h4>Edit Mata Kuliah</h4>
<form action="{{ route('mata-kuliah.update', $mataKuliah) }}" method="POST" class="card p-4 shadow-sm">
    @csrf @method('PUT')
    <div class="mb-3"><label>Kode MK</label><input type="text" name="kode_mk" value="{{ $mataKuliah->kode_mk }}" class="form-control" required></div>
    <div class="mb-3"><label>Nama MK</label><input type="text" name="nama_mk" value="{{ $mataKuliah->nama_mk }}" class="form-control" required></div>
    <div class="mb-3"><label>SKS</label><input type="number" name="sks" value="{{ $mataKuliah->sks }}" class="form-control" min="1" max="6" required></div>
    <div class="mb-3"><label>Semester</label><input type="number" name="semester" value="{{ $mataKuliah->semester }}" class="form-control" min="1" max="8" required></div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
