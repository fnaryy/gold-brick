<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

/**
 * Content block ("плашка") — an admin-managed homepage section.
 *
 * @property int         $id
 * @property string      $layout   'text' | 'gallery'
 * @property string|null $eyebrow
 * @property string      $title
 * @property string|null $body
 * @property string|null $image
 * @property bool        $is_active
 * @property int         $order
 */
class ContentBlock extends Model implements Sortable
{
    use HasFactory;
    use SortableTrait;

    public const LAYOUT_TEXT    = 'text';
    public const LAYOUT_GALLERY = 'gallery';

    public const LAYOUTS = [
        self::LAYOUT_TEXT    => 'Текст + фото (например, «Музей»)',
        self::LAYOUT_GALLERY => 'Галерея фотографий',
    ];

    protected $fillable = [
        'layout',
        'eyebrow',
        'title',
        'body',
        'image',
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

    public function images(): HasMany
    {
        return $this->hasMany(ContentBlockImage::class)->orderBy('sort_order');
    }

    /**
     * Public URL for the main image (or a placeholder when missing).
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->image) {
                return asset('img/placeholder.svg');
            }

            return Storage::disk('public')->url($this->image);
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
