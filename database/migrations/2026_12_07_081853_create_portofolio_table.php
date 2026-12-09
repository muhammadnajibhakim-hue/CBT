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
        Schema::create('portofolio', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 150);
            $table->string('slug', 180)->unique();
            $table->string('kategori', 100)->default('Website');
            $table->text('deskripsi');
            $table->string('gambar', 255)->nullable();
            $table->string('link', 255)->nullable();
            $table->string('status', 20)->default('publish')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portofolio');
    }
};
