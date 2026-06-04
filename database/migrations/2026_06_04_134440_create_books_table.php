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
            $table->string('isbn', 20)->nullable()->unique();
            $table->string('publisher')->nullable();
            $table->year('published_year')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->integer('quantity')->default(1);
            $table->integer('available_quantity')->default(1);
            $table->string('location')->nullable();
            $table->string('language', 50)->default('English');
            $table->integer('pages')->nullable();
            $table->string('qr_code')->nullable()->unique();
            $table->string('isbn_13', 17)->nullable();
            $table->string('open_library_key')->nullable();
            $table->enum('status', ['available', 'damaged', 'lost', 'discarded'])->default('available');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['title', 'author']);
            $table->index('isbn');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
