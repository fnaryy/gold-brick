<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Услуга может быть активна (is_active) — то есть продаваться на кассе
 * ресепшена — но не показываться на публичном сайте для онлайн-брони
 * (show_on_site = false). Нужно для услуг вроде «Вход в музей» или
 * «Экскурсовод», которые продаются только на месте.
 *
 * Default true — все существующие мероприятия остаются видимыми на сайте,
 * как и раньше.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('show_on_site')->default(true)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('show_on_site');
        });
    }
};
