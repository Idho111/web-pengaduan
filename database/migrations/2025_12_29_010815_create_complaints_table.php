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
    Schema::create('complaints', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->string('nama');
        $table->string('jurusan');
        $table->string('kategori');
        $table->string('judul');
        $table->string('lokasi');
        $table->text('deskripsi');
        $table->string('image')->nullable();
        $table->boolean('is_anonim')->default(false);
        $table->string('status')->default('Diajukan');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
