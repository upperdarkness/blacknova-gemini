<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Sectors (The Map)
        Schema::create('sectors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('x')->index();
            $table->integer('y')->index();
            $table->integer('z')->index();
            $table->enum('zone_type', ['federation', 'void', 'war'])->default('federation');
            $table->boolean('has_port')->default(false);
            $table->timestamps();
            $table->unique(['x', 'y', 'z']);
        });

        // 2. Links (The Graph)
        Schema::create('sector_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->foreignId('target_sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->boolean('is_one_way')->default(false);
            $table->unique(['source_sector_id', 'target_sector_id']);
        });

        // 3. Ports (The Economy)
        Schema::create('ports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sector_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->jsonb('commodities'); // {ore: {stock:100, capacity:1000, base_price:10}}
            $table->timestamps();
        });

        // 4. Ships (The Player)
        Schema::create('ships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->foreignId('sector_id')->constrained('sectors');
            $table->integer('hull')->default(100);
            $table->integer('energy')->default(1000);
            $table->integer('turns')->default(100);
            $table->bigInteger('credits')->default(1000);
            $table->jsonb('cargo')->default('{}'); 
            $table->jsonb('components')->default('{"engines":1, "lasers":1, "shields":0}'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ships');
        Schema::dropIfExists('ports');
        Schema::dropIfExists('sector_links');
        Schema::dropIfExists('sectors');
    }
};