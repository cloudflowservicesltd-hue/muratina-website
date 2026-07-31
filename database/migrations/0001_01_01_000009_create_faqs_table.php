<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category')->default('General');   // "About the brew", "Ordering & delivery", etc.
            $table->string('question');
            $table->text('answer');                           // HTML allowed
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->index(['category', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
