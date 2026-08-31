<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Расход, вручную записанный супер-админом на странице «Расходы»
 * (App\Filament\Reception\Pages\Expenses) — просто сумма + описание для
 * собственного учёта трат, не связано с кассой (Sale) или бронированиями.
 *
 * @property int         $id
 * @property int         $amount
 * @property string      $description
 * @property int|null    $created_by
 * @property string|null $created_by_name
 * @property \Carbon\Carbon $created_at
 * @property-read User|null $author
 */
class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'description',
        'created_by',
        'created_by_name',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected function amountFormatted(): Attribute
    {
        return Attribute::get(fn (): string => number_format($this->amount, 0, ',', ' ').' ₽');
    }
}
