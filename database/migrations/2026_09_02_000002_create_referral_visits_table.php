<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Отметки «пришёл человек из такого-то источника», которые сотрудник
 * ресепшена ставит в течение смены (см. App\Filament\Reception\Pages\Referrals).
 * Одна строка = одно нажатие кнопки +N, visitors_count — сколько человек за раз.
 * Счётчик «за смену» на странице — это сумма visitors_count за сегодняшний день.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_visits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('referral_source_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('visitors_count')->default(1);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('created_by_name')->nullable();

            $table->timestamps();

            $table->index('created_at');
            $table->index(['referral_source_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_visits');
    }
};
