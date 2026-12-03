<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('validasi_kajians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kajian_id')->constrained('kajians')->restrictOnDelete();
            $table->foreignId('validator_id')->constrained('users')->restrictOnDelete();
            $table->string('status_keputusan', 30);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('validasi_kajians');
    }
};