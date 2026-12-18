<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiakadFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_berhasil(): void
    {
        $user = User::factory()->create(['email' => 'admin@siakad.test', 'password' => bcrypt('password123'), 'role' => 'admin']);
        $response = $this->post('/login', ['email' => 'admin@siakad.test', 'password' => 'password123']);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_otorisasi_role_mahasiswa_ditolak_di_halaman_admin(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $response = $this->actingAs($user)->get('/mahasiswa');
        $response->assertStatus(403);
    }

    public function test_admin_dapat_menambah_mata_kuliah(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->post('/mata-kuliah', [
            'kode_mk' => 'TEST101',
            'nama_mk' => 'Testing Web',
            'sks' => 3,
            'semester' => 3,
        ]);
        $response->assertRedirect('/mata-kuliah');
        $this->assertDatabaseHas('mata_kuliah', ['kode_mk' => 'TEST101']);
    }

    public function test_api_mata_kuliah_mengembalikan_json(): void
    {
        MataKuliah::create(['kode_mk' => 'API101', 'nama_mk' => 'REST API', 'sks' => 2, 'semester' => 3]);
        $response = $this->getJson('/api/v1/mata-kuliah');
        $response->assertStatus(200)->assertJsonStructure(['success', 'message', 'data']);
    }

    public function test_aturan_bisnis_krs_duplikat_ditolak(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $mhs = Mahasiswa::create(['user_id' => $user->id, 'nim' => '251011700945', 'nama_lengkap' => 'Amos', 'prodi' => 'SI', 'semester_aktif' => 3]);
        $mk = MataKuliah::create(['kode_mk' => 'SIF301', 'nama_mk' => 'Rekayasa Web', 'sks' => 2, 'semester' => 3]);

        $this->actingAs($user)->post('/krs', [
            'mahasiswa_id' => $mhs->id,
            'mata_kuliah_id' => $mk->id,
            'semester_tahun' => '2026/2027 Gasal',
        ]);

        $this->actingAs($user)->post('/krs', [
            'mahasiswa_id' => $mhs->id,
            'mata_kuliah_id' => $mk->id,
            'semester_tahun' => '2026/2027 Gasal',
        ])->assertSessionHas('error');
    }
}
