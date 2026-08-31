<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Расходы, которые фиксирует супер-админ на ресепшене (см.
 * App\Filament\Reception\Pages\Expenses) — отдельный от Sale учёт трат,
 * никак не связан с кассой/бронированиями, только сумма + описание.
 *
 * created_by_name — снэпшот на момент записи, чтобы увольнение сотрудника
 * не портило историю (та же идея, что у sales.cashier_name).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('amount');
            $table->string('description');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('created_by_name')->nullable();

            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
