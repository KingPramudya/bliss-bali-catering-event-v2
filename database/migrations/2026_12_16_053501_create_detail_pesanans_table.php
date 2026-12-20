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
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel pesanan
            $table->foreignId('pesanan_id')
                ->constrained('pesanan')
                ->cascadeOnDelete();

            // Relasi ke tabel paket catering
            $table->foreignId('paket_catering_id')
                ->nullable()
                ->constrained('paket_catering')
                ->nullOnDelete();

            // Menyimpan nama paket saat pesanan dibuat
            $table->string('nama_paket');

            // Jumlah paket yang dipesan
            $table->unsignedInteger('jumlah')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
