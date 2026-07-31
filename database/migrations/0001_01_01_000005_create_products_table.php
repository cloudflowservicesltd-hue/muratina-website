<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('size')->nullable();         // e.g. "750 ml"
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 8)->default('KSh');
            $table->string('tagline')->nullable();      // one-line benefit
            $table->text('description')->nullable();
            $table->string('abv')->nullable();          // e.g. "5% ABV"
            $table->string('badge')->nullable();         // Best Seller / Premium / Limited
            $table->string('stock')->default('In Stock'); // In Stock / Pre-order / Out of Stock
            $table->string('image')->nullable();         // storage path
            $table->boolean('is_featured')->default(false);
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->index(['is_featured', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
