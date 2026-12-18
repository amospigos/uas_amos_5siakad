<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [
            'total_mahasiswa' => Mahasiswa::count(),
            'total_mk' => MataKuliah::count(),
            'total_krs' => Krs::count(),
        ];

        $ips = null;
        if ($user->role === 'mahasiswa' && $user->mahasiswa) {
            $ips = $user->mahasiswa->hitungIps('2026/2027 Gasal');
        }

        return view('dashboard.index', compact('user', 'stats', 'ips'));
    }
}
