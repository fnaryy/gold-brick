<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Independent counterpart to show_on_site: controls whether a service is
 * offered in the reception cash register (Cashier), regardless of whether
 * it's also bookable on the public site. A service can be site-only
 * (Фокусник), reception-only (Вход в музей) or both (Робототехника).
 *
 * Default true — preserves current behaviour (Cashier used to just pull
 * every active Event with no filtering at all).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('show_on_reception')->default(true)->after('show_on_site');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('show_on_reception');
        });
    }
};
