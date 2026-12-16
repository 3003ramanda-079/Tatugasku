<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode', 20)->nullable();
            $table->string('nama');
            $table->string('dosen')->nullable();
            $table->unsignedTinyInteger('sks')->default(2);
            $table->unsignedTinyInteger('semester')->nullable();
            $table->string('hari', 10)->nullable();
            $table->string('jam', 20)->nullable();
            $table->string('warna', 7)->default('#2563eb');
            $table->timestamps();

            $table->unique(['user_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliah');
    }
};
