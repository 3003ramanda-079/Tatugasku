<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('matkul_id')->constrained('mata_kuliah')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('link')->nullable();
            $table->date('deadline');
            $table->string('prioritas')->default('sedang');   // rendah | sedang | tinggi
            $table->string('status')->default('belum');       // belum | proses | selesai
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status', 'deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
