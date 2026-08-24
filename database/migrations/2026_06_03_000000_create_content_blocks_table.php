<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Content blocks ("плашки") — admin-managed homepage sections such as
 * a museum intro (text + image) or a photo gallery. Shown only when active.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('layout')->default('text'); // 'text' | 'gallery'
            $table->string('eyebrow')->nullable();      // small uppercase label
            $table->string('title');
            $table->longText('body')->nullable();       // rich text
            $table->string('image')->nullable();        // main image (text layout)
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('order')->index();
            $table->timestamps();

            $table->index(['is_active', 'order']);
        });

        Schema::create('content_block_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_block_id')->constrained('content_blocks')->cascadeOnDelete();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['content_block_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_block_images');
        Schema::dropIfExists('content_blocks');
    }
};
