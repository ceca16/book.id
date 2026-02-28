<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('isbn', 20)->unique()->nullable();
            $table->text('description')->nullable();
            $table->string('author', 150);
            $table->string('publisher', 150)->nullable();
            $table->integer('publication_year')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->integer('total_copies')->default(1);
            $table->integer('available_copies')->default(1);
            $table->string('language', 50)->default('Indonesia');
            $table->integer('pages')->nullable();
            $table->string('format')->default('Buku Fisik'); // Buku Fisik, E-Book, Audio Book
            $table->decimal('rating', 3, 2)->default(0);
            $table->string('cover_image')->nullable();
            $table->timestamps();
            
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
