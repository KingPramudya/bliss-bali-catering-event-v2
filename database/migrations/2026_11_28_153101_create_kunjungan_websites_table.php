<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan_website', function (Blueprint $table) {
            $table->id();

            $table->string('session_id', 100)->nullable();
            $table->string('halaman', 150);
            $table->timestamp('waktu_kunjungan')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan_website');
    }
};
