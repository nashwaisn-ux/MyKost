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
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique();
            $table->string('tipe');
            $table->unsignedInteger('harga');
            $table->text('fasilitas')->nullable();
            $table->string('foto')->nullable();   // simpan PATH, bukan URL
            $table->string('status')->default('kosong'); // kosong | terisi | perbaikan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
