<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nim', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('prodi', 50)->default('Sistem Informasi');
            $table->unsignedTinyInteger('semester_aktif')->default(1);
            $table->string('foto_profil')->nullable();
            $table->timestamps();
            $table->index('prodi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
