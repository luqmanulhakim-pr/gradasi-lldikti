<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatan')->nullOnDelete();
            $table->foreignId('episode_id')->nullable()->constrained('episodes')->nullOnDelete();
            $table->string('caption');
            $table->string('kategori')->nullable()->comment('Contoh: KKN, Workshop, Pameran, dll');
            $table->string('path_foto')->comment('Path ke storage');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('is_featured')->default(false)->comment('Tampil di grid featured landing page');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
