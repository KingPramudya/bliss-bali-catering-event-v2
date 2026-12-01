<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan_paket', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paket_catering_id')
                  ->constrained('paket_catering')
                  ->cascadeOnDelete();

            $table->string('session_id', 100)->nullable();
            $table->timestamp('waktu_kunjungan')->useCurrent();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan_paket');
    }
};
