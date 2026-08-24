<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 'admin' — полный доступ к /admin (контент, брони, мероприятия).
     * 'reception' — доступ только к /reception (касса + статистика).
     *
     * Default 'admin' — все существующие пользователи остаются полными
     * администраторами, отдельный бэкофил не нужен.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('admin')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
