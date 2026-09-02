<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Источник трафика ресепшена (Инстаграм, ВК, Телеграм, лифт, баннер…),
 * который сотрудник заводит сам на странице App\Filament\Reception\Pages\Referrals.
 * Справочник названий; сами отметки посетителей — в ReferralVisit.
 *
 * @property int         $id
 * @property string      $name
 * @property int         $sort
 * @property int|null    $created_by
 * @property string|null $created_by_name
 * @property \Carbon\Carbon $created_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ReferralVisit> $visits
 * @property-read User|null $author
 */
class ReferralSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sort',
        'created_by',
        'created_by_name',
    ];

    protected $casts = [
        'sort' => 'integer',
    ];

    public function visits(): HasMany
    {
        return $this->hasMany(ReferralVisit::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
