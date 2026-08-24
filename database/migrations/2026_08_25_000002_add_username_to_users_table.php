<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Логин в /admin и /reception теперь по короткому username, а не email
 * (проще заводить и запоминать доступы сотрудникам музея) — см.
 * App\Filament\Auth\UsernameLogin. Колонка email остаётся (обязательна по
 * исходной схеме), но в аутентификации больше не участвует.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
};
