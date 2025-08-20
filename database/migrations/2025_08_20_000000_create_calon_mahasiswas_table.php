<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('calon_mahasiswas', function (Blueprint $table) {
            $table->id(); // Nomor Calon Mahasiswa (auto increment)
            $table->string('nama');
            $table->string('fakultas');
            $table->string('program_studi');
            $table->unsignedSmallInteger('tahun_masuk'); // 4 digit
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('calon_mahasiswas');
    }
};
