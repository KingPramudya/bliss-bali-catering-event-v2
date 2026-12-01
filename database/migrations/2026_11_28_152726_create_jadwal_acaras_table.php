<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_acara', function (Blueprint $table) {
            $table->id();

            $table->string('nama_acara', 150);
            $table->date('tanggal_acara');
            $table->time('waktu_acara')->nullable();
            $table->string('lokasi')->nullable();
            $table->text('keterangan')->nullable();

            $table->string('status', 30)->default('terjadwal');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_acara');
    }
};
