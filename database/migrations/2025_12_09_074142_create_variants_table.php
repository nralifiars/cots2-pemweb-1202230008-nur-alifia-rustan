<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('variants', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // Ini Nama variannya, misal: "Intel i5 / 8GB"
            $table->text('description');          // Deskripsi varian seperti apa misall spesifikasinyaa
            $table->foreignId('product_id')       // Foreign key ke tabel products
                  ->constrained()                 // Nnati iniii Otomatis ke products.id
                  ->onDelete('cascade');          // Opsional: hapus varian jika produk dihapus
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('variants');
    }
};