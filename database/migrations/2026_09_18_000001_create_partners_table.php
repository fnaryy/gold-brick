<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Партнёры ("Наши партнёры") — плашка внизу главной страницы: логотип +
 * название, по клику открывается карточка с описанием и соцсетями.
 * Список ведёт админ (см. App\Filament\Resources\PartnerResource).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->string('vk_url')->nullable();
            $table->string('website_url')->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('order')->index();

            $table->timestamps();

            $table->index(['is_active', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
