<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Buat tabel master konten landing
        Schema::create('konten_landing', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->string('label');
            $table->text('nilai')->nullable();
            $table->enum('tipe', ['teks', 'angka', 'gambar'])->default('teks');
            $table->string('grup')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten_landing');
    }
};
