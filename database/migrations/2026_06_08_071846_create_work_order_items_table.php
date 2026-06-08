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
         Schema::create('work_order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('work_order_id')->constrained()->onDelete('cascade');
        $table->enum('tipe', ['servis', 'sparepart']);
        $table->nullableMorphs('itemable'); // relasi ke services atau spare_parts
        $table->string('nama');             // snapshot nama saat transaksi
        $table->integer('qty')->default(1);
        $table->decimal('harga_satuan', 12, 2);
        $table->decimal('subtotal', 12, 2);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_order_items');
    }
};
