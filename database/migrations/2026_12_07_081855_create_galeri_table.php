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
        Schema::create('galeri', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 100);
            $table->string('kategori', 100)->default('Dokumentasi');
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 255);
            $table->string('status', 20)->default('aktif')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
