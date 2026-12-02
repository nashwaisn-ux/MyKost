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
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sewa_id')->constrained()->restrictOnDelete();
            $table->date('periode');                       // selalu tanggal 1 bulan tsb
            $table->unsignedInteger('jumlah');
            $table->date('jatuh_tempo');
            $table->string('status')->default('belum');    // belum | menunggu | lunas
            $table->timestamps();

            $table->unique(['sewa_id', 'periode']);        // 1 tagihan per sewa per bulan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};