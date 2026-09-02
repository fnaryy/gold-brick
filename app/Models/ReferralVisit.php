<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Отметка «пришёл человек» по конкретному источнику, поставленная сотрудником
 * ресепшена в течение смены (см. App\Filament\Reception\Pages\Referrals).
 * visitors_count — сколько человек за одно нажатие (+1 / +2 / +5).
 *
 * @property int         $id
 * @property int         $referral_source_id
 * @property int         $visitors_count
 * @property int|null    $created_by
 * @property string|null $created_by_name
 * @property \Carbon\Carbon $created_at
 * @property-read ReferralSource|null $source
 * @property-read User|null $author
 */
class ReferralVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'referral_source_id',
        'visitors_count',
        'created_by',
        'created_by_name',
    ];

    protected $casts = [
        'visitors_count' => 'integer',
    ];

    public function source(): BelongsTo
    {
        return $this->belongsTo(ReferralSource::class, 'referral_source_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
