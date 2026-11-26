<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->string('kapasitas', 40);
            $table->string('konsol', 120);
            $table->string('tv', 80);
            $table->text('fasilitas');
            $table->unsignedInteger('harga_per_jam');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipe_ruangan');
    }
};
