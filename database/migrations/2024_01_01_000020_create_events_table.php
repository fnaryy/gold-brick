<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Events — activities offered by COLD Bricks.
 * `order` is unique to allow deterministic drag-drop sorting.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('price')->default(0); // RUB, whole rubles
            $table->string('short_description', 500);
            $table->longText('full_description')->nullable();
            $table->string('image')->nullable(); // main image — relative path in storage
            $table->boolean('is_active')->default(true);
            // `order` is not unique on purpose: drag-drop reordering in
            // MySQL would temporarily collide on a unique constraint mid-transaction.
            $table->unsignedInteger('order')->index();
            $table->timestamps();

            $table->index(['is_active', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
