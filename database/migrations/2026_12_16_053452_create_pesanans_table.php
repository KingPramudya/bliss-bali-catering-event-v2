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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();

            // Admin yang membuat data pesanan
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Informasi pesanan
            $table->string('kode_pesanan')->unique()->nullable();
            $table->string('nama_pelanggan');
            $table->string('no_whatsapp');
            $table->string('jenis_acara');
            $table->date('tanggal_acara');
            $table->time('waktu_acara')->nullable();
            $table->unsignedInteger('jumlah_tamu');
            $table->text('lokasi_acara');
            $table->text('catatan')->nullable();

            // Status pesanan
            $table->enum('status', [
                'menunggu_konfirmasi',
                'dikonfirmasi',
                'ditolak',
                'dibatalkan',
                'selesai',
            ])->default('menunggu_konfirmasi');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
