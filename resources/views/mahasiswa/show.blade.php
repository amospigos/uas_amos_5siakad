@extends('layouts.app')
@section('title', 'Detail Mahasiswa')
@section('content')
<div class="card p-4 shadow-sm">
    <h4>{{ $mahasiswa->nama_lengkap }} ({{ $mahasiswa->nim }})</h4>
    <p>Prodi: {{ $mahasiswa->prodi }} | Semester: {{ $mahasiswa->semester_aktif }} | <strong>IPS: {{ number_format($ips, 2) }}</strong></p>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>
@endsection
