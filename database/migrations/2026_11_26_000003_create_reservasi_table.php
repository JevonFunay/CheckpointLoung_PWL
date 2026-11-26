<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('ruangan_id')->constrained('ruangan')->restrictOnDelete();
            $table->dateTime('mulai');
            $table->dateTime('selesai');
            $table->unsignedInteger('harga_per_jam');
            $table->unsignedBigInteger('total_harga');
            $table->enum('status', ['dipesan', 'dibatalkan'])->default('dipesan');
            $table->timestamps();

            $table->index(['ruangan_id', 'status', 'mulai']);
            $table->index(['pelanggan_id', 'mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
