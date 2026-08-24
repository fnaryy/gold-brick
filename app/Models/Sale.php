<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Разовая продажа, пробитая кассиром на ресепшене (не связана с онлайн-
 * бронированием Booking — посетитель пришёл и оплатил услугу на месте).
 *
 * @property int         $id
 * @property int|null    $event_id
 * @property string      $service_name
 * @property int         $unit_price
 * @property int         $visitors_count
 * @property int         $amount
 * @property string      $payment_method
 * @property int|null    $cashier_id
 * @property string|null $cashier_name
 * @property \Carbon\Carbon $created_at
 * @property-read Event|null $event
 * @property-read User|null  $cashier
 */
class Sale extends Model
{
    use HasFactory;

    public const PAYMENT_CASH = 'cash';
    public const PAYMENT_CARD = 'card';

    public const PAYMENT_METHODS = [
        self::PAYMENT_CASH => 'Наличные',
        self::PAYMENT_CARD => 'Карта',
    ];

    protected $fillable = [
        'event_id',
        'service_name',
        'unit_price',
        'visitors_count',
        'amount',
        'payment_method',
        'cashier_id',
        'cashier_name',
    ];

    protected $casts = [
        'unit_price'     => 'integer',
        'visitors_count' => 'integer',
        'amount'         => 'integer',
    ];

    // -----------------------------------------------------------------
    // Relations
    // -----------------------------------------------------------------

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    // -----------------------------------------------------------------
    // Scopes
    // -----------------------------------------------------------------

    /**
     * Ограничить выборку календарным месяцем, к которому принадлежит $month.
     */
    public function scopeForMonth(Builder $query, Carbon $month): Builder
    {
        return $query->whereBetween('created_at', [
            $month->copy()->startOfMonth(),
            $month->copy()->endOfMonth(),
        ]);
    }

    // -----------------------------------------------------------------
    // Accessors
    // -----------------------------------------------------------------

    protected function amountFormatted(): Attribute
    {
        return Attribute::get(fn (): string => number_format($this->amount, 0, ',', ' ').' ₽');
    }
}
