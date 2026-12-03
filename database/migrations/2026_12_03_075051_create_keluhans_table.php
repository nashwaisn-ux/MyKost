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
        Schema::create('keluhans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('kamar_id')->constrained()->restrictOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('foto')->nullable();      // simpan PATH
            $table->string('status')->default('baru'); // baru | diproses | selesai
            $table->text('tanggapan')->nullable();   // balasan admin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluhans');
    }
};