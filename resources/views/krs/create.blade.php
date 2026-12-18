@extends('layouts.app')
@section('title', 'Ambil KRS')
@section('content')
<h4>Ambil KRS (Maksimal 24 SKS / Semester)</h4>
<form action="{{ route('krs.store') }}" method="POST" class="card p-4 shadow-sm">
    @csrf
    <div class="mb-3"><label>Mahasiswa</label>
        <select name="mahasiswa_id" class="form-select" required>
            @foreach($mahasiswa as $m)<option value="{{ $m->id }}">{{ $m->nim }} - {{ $m->nama_lengkap }}</option>@endforeach
        </select>
    </div>
    <div class="mb-3"><label>Mata Kuliah</label>
        <select name="mata_kuliah_id" class="form-select" required>
            @foreach($mataKuliah as $mk)<option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)</option>@endforeach
        </select>
    </div>
    <div class="mb-3"><label>Semester Tahun</label><input type="text" name="semester_tahun" value="2026/2027 Gasal" class="form-control" required></div>
    <button class="btn btn-primary">Ambil Mata Kuliah</button>
</form>
@endsection
