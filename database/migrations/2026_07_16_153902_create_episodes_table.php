<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('episodes', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->comment('e.g. Episode 4');
            $table->string('judul')->comment('e.g. Inovasi Desa');
            $table->text('deskripsi')->nullable();
            $table->string('link')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('warna')->default('gradasi-primary');
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('episodes');
    }
};
