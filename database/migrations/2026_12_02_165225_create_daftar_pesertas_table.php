<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daftar_pesertas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran_kajians')->cascadeOnDelete();
            $table->foreignId('kajian_id')->constrained('kajians')->restrictOnDelete();
            $table->string('nama_peserta', 100);
            $table->string('jenis_kelamin', 20);
            $table->boolean('is_hadir')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daftar_pesertas');
    }
};