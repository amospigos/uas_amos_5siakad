<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';
    protected $fillable = ['user_id', 'nim', 'nama_lengkap', 'prodi', 'semester_aktif', 'foto_profil'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function hitungIps(?string $semesterTahun = null): float
    {
        $query = $this->krs()->with(['mataKuliah', 'nilai'])->whereHas('nilai');
        if ($semesterTahun) {
            $query->where('semester_tahun', $semesterTahun);
        }
        $items = $query->get();
        $totalSks = 0;
        $totalBobot = 0;

        foreach ($items as $item) {
            $sks = $item->mataKuliah->sks ?? 0;
            $bobot = $item->nilai->bobot ?? 0;
            $totalSks += $sks;
            $totalBobot += ($sks * $bobot);
        }

        return $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.00;
    }
}
