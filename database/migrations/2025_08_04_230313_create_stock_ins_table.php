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
    Schema::create('stock_ins', function (Blueprint $table) {
        $table->id();

        // WAJIB: tipe sama seperti id di tabel products
        $table->unsignedBigInteger('product_id');
        $table->date('tanggal');
        $table->integer('quantity');
        $table->boolean('is_awal')->default(false);

        $table->timestamps();

        // Foreign key HARUS setelah kolom didefinisikan
        $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_ins');
    }
};
