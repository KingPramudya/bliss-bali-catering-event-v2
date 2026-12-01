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
    Schema::create('detail_paket', function (Blueprint $table) {
        $table->id();

        $table->foreignId('paket_catering_id')
              ->constrained('paket_catering')
              ->cascadeOnDelete();

        $table->foreignId('item_menu_id')
              ->constrained('item_menu')
              ->cascadeOnDelete();

        $table->timestamps();

        $table->unique([
            'paket_catering_id',
            'item_menu_id'
        ]);
    });
}

public function down(): void
{
    Schema::dropIfExists('detail_paket');
}

};
