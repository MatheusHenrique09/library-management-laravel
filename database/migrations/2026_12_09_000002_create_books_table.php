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
            $table->string('title');
            $table->string('author');
            $table->string('isbn', 13)->unique();       // ISBN-10 ou ISBN-13, sem hífens
            $table->string('genre', 100);
            $table->unsignedSmallInteger('publication_year');
            $table->decimal('price', 8, 2);
            $table->unsignedInteger('copies')->default(0); // exemplares
            $table->timestamps();

            $table->index('title');
            $table->index('author');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
