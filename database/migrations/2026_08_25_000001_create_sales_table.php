<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Разовые продажи на кассе ресепшена (не связаны с онлайн-бронированием
 * Booking — посетитель пришёл без брони, кассир пробивает оплату на месте).
 *
 * service_name/unit_price/cashier_name — снэпшоты на момент продажи, чтобы
 * удаление/переименование Event или увольнение сотрудника не портили
 * историческую статистику.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
            $table->string('service_name');
            $table->unsignedInteger('unit_price')->default(0);

            $table->unsignedInteger('visitors_count')->default(1);
            $table->unsignedInteger('amount')->default(0);
            $table->string('payment_method')->default('cash');

            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cashier_name')->nullable();

            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
