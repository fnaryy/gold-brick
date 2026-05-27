<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bookings — submitted via the public form.
 * Reminder flags prevent duplicate emails from the hourly scheduler.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->restrictOnDelete();
            $table->date('date');
            $table->foreignId('time_slot_id')->constrained('time_slots')->restrictOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 32);
            $table->foreignId('city_id')->constrained('cities')->restrictOnDelete();
            $table->enum('status', ['pending', 'processed', 'canceled'])->default('pending');

            // Reminder bookkeeping.
            $table->boolean('reminder_sent_1day')->default(false);
            $table->boolean('reminder_sent_3day')->default(false);

            $table->timestamps();

            $table->index(['date', 'status']);
            $table->index(['date', 'reminder_sent_1day']);
            $table->index(['date', 'reminder_sent_3day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
