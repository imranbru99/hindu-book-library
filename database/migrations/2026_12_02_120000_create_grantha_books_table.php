<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grantha_books', function (Blueprint $table) {
            $table->id();
            $table->string('book_title');
            $table->string('author_name');
            $table->string('shelf_code');
            $table->date('borrowed_on')->nullable();
            $table->string('borrower');
            $table->boolean('returned')->default(false);
            $table->text('subject')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grantha_books');
    }
};
