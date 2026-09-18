<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

/**
 * Партнёр — карточка в плашке «Наши партнёры» внизу главной страницы
 * (см. resources/views/site/index.blade.php): логотип + название в сетке,
 * по клику открывается модалка с описанием и ссылками на соцсети/сайт.
 * Список полностью ведётся в админке (App\Filament\Resources\PartnerResource).
 *
 * @property int         $id
 * @property string      $name
 * @property string|null $logo
 * @property string|null $description
 * @property string|null $vk_url
 * @property string|null $website_url
 * @property bool        $is_active
 * @property int         $order
 */
class Partner extends Model implements Sortable
{
    use HasFactory;
    use SortableTrait;

    protected $fillable = [
        'name',
        'logo',
        'description',
        'vk_url',
        'website_url',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order'     => 'integer',
    ];

    public array $sortable = [
        'order_column_name'  => 'order',
        'sort_when_creating' => true,
    ];

    /**
     * Public URL for the logo (falls back to a placeholder, same convention
     * as ContentBlock::imageUrl / ContentBlockImage::imageUrl).
     */
    protected function logoUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->logo) {
                return asset('img/placeholder.svg');
            }

            return Storage::disk('public')->url($this->logo);
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
