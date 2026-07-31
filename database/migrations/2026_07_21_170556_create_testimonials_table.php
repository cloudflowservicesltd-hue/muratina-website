<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // Customer name
            $table->string('location')->nullable();         // "Nairobi · Karen"
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('quote')->nullable();              // Pull-quote shown beside the video
            $table->string('video');                        // Storage path or external URL (mp4/webm/youtube embed)
            $table->string('poster')->nullable();           // Video poster image (optional)
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
