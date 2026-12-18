<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';
    protected $fillable = ['krs_id', 'nilai_angka', 'nilai_huruf', 'bobot'];

    public function krs()
    {
        return $this->belongsTo(Krs::class);
    }

    public static function konversiNilai(float $angka): array
    {
        if ($angka >= 85) return ['huruf' => 'A', 'bobot' => 4.00];
        if ($angka >= 75) return ['huruf' => 'B', 'bobot' => 3.00];
        if ($angka >= 65) return ['huruf' => 'C', 'bobot' => 2.00];
        if ($angka >= 50) return ['huruf' => 'D', 'bobot' => 1.00];
        return ['huruf' => 'E', 'bobot' => 0.00];
    }
}
