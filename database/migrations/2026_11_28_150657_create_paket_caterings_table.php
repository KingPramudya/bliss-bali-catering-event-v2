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
    Schema::create('paket_catering', function (Blueprint $table) {
        $table->id();

        $table->foreignId('kategori_id')
              ->constrained('kategori')
              ->restrictOnDelete();

        $table->string('nama_paket', 150);
        $table->string('deskripsi_singkat')->nullable();
        $table->text('deskripsi')->nullable();
        $table->string('foto')->nullable();
        $table->boolean('status')->default(true);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_caterings');
    }
};
