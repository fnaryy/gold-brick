<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-photo caption for content-block galleries ("ряд фотографий").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_block_images', function (Blueprint $table) {
            $table->string('caption')->nullable()->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('content_block_images', function (Blueprint $table) {
            $table->dropColumn('caption');
        });
    }
};
