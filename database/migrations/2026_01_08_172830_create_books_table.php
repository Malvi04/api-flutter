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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');              // Judul buku
            $table->string('cover')->nullable();  // Nama file gambar
            $table->string('author');             // Penulis
            $table->foreignId('category_id')->constrained()->cascadeOnDelete(); // Kategori
            $table->integer('pages');             // Jumlah halaman
            $table->year('year');                 // Tahun terbit
            $table->integer('stock');             // Stok buku
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
