<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->foreignId('episode_id')->nullable()->constrained('episodes')->nullOnDelete();
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->unsignedSmallInteger('jumlah_pt')->nullable();
            $table->unsignedSmallInteger('jumlah_dpl')->nullable();
            $table->unsignedSmallInteger('jumlah_mahasiswa')->nullable();
            $table->unsignedSmallInteger('jumlah_kecamatan')->nullable();
            $table->unsignedSmallInteger('jumlah_desa')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('thumbnail')->nullable()->comment('Path ke storage');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
