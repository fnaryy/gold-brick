<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Источники трафика, которые сотрудник ресепшена заводит сам на странице
 * «Источники» (см. App\Filament\Reception\Pages\Referrals): Инстаграм, ВК,
 * Телеграм, лифт, баннер и т.п. Сам подсчёт пришедших людей — в
 * referral_visits, здесь только справочник названий.
 *
 * created_by_name — снэпшот на момент создания, чтобы увольнение сотрудника
 * не портило историю (та же идея, что у sales.cashier_name / expenses).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_sources', function (Blueprint $table) {
            $table->id();

            $table->string('name', 60);
            $table->unsignedInteger('sort')->default(0);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('created_by_name')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_sources');
    }
};
