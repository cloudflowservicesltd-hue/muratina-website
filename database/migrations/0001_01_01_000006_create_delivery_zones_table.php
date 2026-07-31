<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();           // zone_a, zone_b, zone_c
            $table->string('name');                     // "Zone A — Central Nairobi"
            $table->string('fee');                      // "KSh 200"
            $table->string('free_at')->nullable();      // "KSh 3,000"
            $table->integer('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};
