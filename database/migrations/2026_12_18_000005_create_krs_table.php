<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->onDelete('cascade');
            $table->string('semester_tahun', 20)->default('2026/2027 Gasal');
            $table->timestamps();
            $table->unique(['mahasiswa_id', 'mata_kuliah_id', 'semester_tahun'], 'krs_unique_mk_per_semester');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};
