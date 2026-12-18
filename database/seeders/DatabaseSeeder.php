<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(   
            ['email' => 'admin@siakad.test'],
            ['name' => 'Admin SIAKAD', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        // Dosen
        $dosenUser = User::updateOrCreate(
            ['email' => 'dosen@siakad.test'],
            ['name' => 'Budi Andi', 'password' => Hash::make('password123'), 'role' => 'dosen']
        );
        $dosen = Dosen::updateOrCreate(
            ['nidn' => '0416049203'],
            ['user_id' => $dosenUser->id, 'nama_lengkap' => 'Budi Andi, S.Kom., M.Kom.', 'bidang_keahlian' => 'Rekayasa Web']
        );

        // Mahasiswa
        $mhsUser = User::updateOrCreate(
            ['email' => 'mahasiswa@siakad.test'],
            ['name' => 'Amos Pigo Siahaan', 'password' => Hash::make('password123'), 'role' => 'mahasiswa']
        );
        $mhs = Mahasiswa::updateOrCreate(
            ['nim' => '251011700945'],
            ['user_id' => $mhsUser->id, 'nama_lengkap' => 'Amos Pigo Siahaan', 'prodi' => 'Sistem Informasi', 'semester_aktif' => 3]
        );

        // Mata Kuliah (10 sample)
        $mks = [
            ['kode_mk' => 'SIF301', 'nama_mk' => 'Rekayasa Web', 'sks' => 2, 'semester' => 3],
            ['kode_mk' => 'SIF302', 'nama_mk' => 'Pemrograman Berorientasi Objek', 'sks' => 3, 'semester' => 3],
            ['kode_mk' => 'SIF303', 'nama_mk' => 'Basis Data Lanjut', 'sks' => 3, 'semester' => 3],
            ['kode_mk' => 'SIF304', 'nama_mk' => 'Analisis & Perancangan Sistem', 'sks' => 3, 'semester' => 3],
            ['kode_mk' => 'SIF305', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3, 'semester' => 3],
            ['kode_mk' => 'SIF306', 'nama_mk' => 'UI/UX Design', 'sks' => 2, 'semester' => 3],
            ['kode_mk' => 'SIF307', 'nama_mk' => 'Statistika Terapan', 'sks' => 3, 'semester' => 3],
            ['kode_mk' => 'SIF308', 'nama_mk' => 'Manajemen Proses Bisnis', 'sks' => 3, 'semester' => 3],
            ['kode_mk' => 'SIF309', 'nama_mk' => 'Keamanan Sistem Informasi', 'sks' => 3, 'semester' => 4],
            ['kode_mk' => 'SIF310', 'nama_mk' => 'ERP & Sistem Enterprise', 'sks' => 3, 'semester' => 4],
        ];

        foreach ($mks as $mk) {
            MataKuliah::updateOrCreate(
                ['kode_mk' => $mk['kode_mk']],
                array_merge($mk, ['dosen_id' => $dosen->id])
            );
        }

        // Sample KRS + Nilai
        $mk1 = MataKuliah::where('kode_mk', 'SIF301')->first();
        $mk2 = MataKuliah::where('kode_mk', 'SIF302')->first();

        $krs1 = Krs::firstOrCreate([
            'mahasiswa_id' => $mhs->id,
            'mata_kuliah_id' => $mk1->id,
            'semester_tahun' => '2026/2027 Gasal',
        ]);
        Nilai::updateOrCreate(
            ['krs_id' => $krs1->id],
            ['nilai_angka' => 90, 'nilai_huruf' => 'A', 'bobot' => 4.00]
        );

        $krs2 = Krs::firstOrCreate([
            'mahasiswa_id' => $mhs->id,
            'mata_kuliah_id' => $mk2->id,
            'semester_tahun' => '2026/2027 Gasal',
        ]);
        Nilai::updateOrCreate(
            ['krs_id' => $krs2->id],
            ['nilai_angka' => 80, 'nilai_huruf' => 'B', 'bobot' => 3.00]
        );
    }
}
