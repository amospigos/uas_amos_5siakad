<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD-Mini')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">SIAKAD-Mini</a>
        @auth
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('mahasiswa.index') }}">Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('mata-kuliah.index') }}">Mata Kuliah</a></li>
                @endif
                @if(in_array(auth()->user()->role, ['admin', 'mahasiswa']))
                    <li class="nav-item"><a class="nav-link" href="{{ route('krs.index') }}">KRS</a></li>
                @endif
                @if(in_array(auth()->user()->role, ['admin', 'dosen']))
                    <li class="nav-item"><a class="nav-link" href="{{ route('nilai.index') }}">Input Nilai</a></li>
                @endif
            </ul>
            <span class="navbar-text text-white me-3">{{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        </div>
        @endauth
    </div>
</nav>
<div class="container pb-5">
    @include('partials.alerts')
    @yield('content')
</div>
</body>
</html>
