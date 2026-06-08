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
       Schema::create('spare_parts', function (Blueprint $table) {
        $table->id();
        $table->string('kode')->unique();       // SP-001
        $table->string('nama');
        $table->string('satuan')->default('pcs'); // pcs, liter, set
        $table->decimal('harga', 12, 2);
        $table->integer('stok')->default(0);
        $table->integer('stok_minimum')->default(5);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spare_parts');
    }
};
