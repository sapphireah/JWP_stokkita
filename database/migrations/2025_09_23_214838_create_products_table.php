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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang', 255);
            $table->string('sku', 50)->unique();
            $table->string('kategori', 100);
            $table->integer('jumlah_stok')->default(0);
            $table->decimal('harga', 10, 2);
            $table->timestamps(); // Ini akan membuat created_at dan last_updated (updated_at)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
