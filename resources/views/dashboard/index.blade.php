@extends('layouts.app')
@section('title', 'Dashboard - SIAKAD-Mini')
@section('content')
<h3 class="mb-4">Dashboard ({{ ucfirst($user->role) }})</h3>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3 shadow-sm"><h6>Total Mahasiswa</h6><h3>{{ $stats['total_mahasiswa'] }}</h3></div></div>
    <div class="col-md-4"><div class="card p-3 shadow-sm"><h6>Total Mata Kuliah</h6><h3>{{ $stats['total_mk'] }}</h3></div></div>
    <div class="col-md-4"><div class="card p-3 shadow-sm"><h6>{{ $ips !== null ? 'IPS Anda' : 'Total KRS' }}</h6><h3>{{ $ips !== null ? number_format($ips, 2) : $stats['total_krs'] }}</h3></div></div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Daftar Mata Kuliah (Integrasi REST API /api/v1/mata-kuliah)</div>
    <div class="card-body">
        <div id="api-loading" class="text-muted">Memuat data dari API...</div>
        <div id="api-error" class="alert alert-danger d-none"></div>
        <table class="table table-striped d-none" id="api-table">
            <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Dosen</th></tr></thead>
            <tbody id="api-tbody"></tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const loading = document.getElementById('api-loading');
    const errBox = document.getElementById('api-error');
    const table = document.getElementById('api-table');
    const tbody = document.getElementById('api-tbody');
    try {
        const res = await fetch('/api/v1/mata-kuliah');
        if (!res.ok) throw new Error('Gagal memuat API (HTTP ' + res.status + ')');
        const json = await res.json();
        tbody.innerHTML = json.data.map(mk => `
            <tr>
                <td>${mk.kode_mk}</td>
                <td>${mk.nama_mk}</td>
                <td>${mk.sks}</td>
                <td>${mk.semester}</td>
                <td>${mk.dosen ?? '-'}</td>
            </tr>
        `).join('');
        loading.classList.add('d-none');
        table.classList.remove('d-none');
    } catch (e) {
        loading.classList.add('d-none');
        errBox.textContent = e.message;
        errBox.classList.remove('d-none');
    }
});
</script>
@endsection
