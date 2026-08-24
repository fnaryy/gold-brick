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
 * Event (activity).
 *
 * @property int    $id
 * @property string $title
 * @property int    $price
 * @property string $short_description
 * @property string|null $full_description
 * @property string|null $image
 * @property bool   $is_active
 * @property int    $order
 */
class Event extends Model implements Sortable
{
    use HasFactory;
    use SortableTrait;

    protected $fillable = [
        'title',
        'price',
        'short_description',
        'full_description',
        'image',
        'is_active',
        'show_on_site',
        'order',
    ];

    protected $casts = [
        'price'        => 'integer',
        'is_active'    => 'boolean',
        'show_on_site' => 'boolean',
        'order'        => 'integer',
    ];

    /**
     * spatie/eloquent-sortable configuration.
     */
    public array $sortable = [
        'order_column_name'  => 'order',
        'sort_when_creating' => true,
    ];

    // -----------------------------------------------------------------
    // Relations
    // -----------------------------------------------------------------

    public function images(): HasMany
    {
        return $this->hasMany(EventImage::class)->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // -----------------------------------------------------------------
    // Accessors
    // -----------------------------------------------------------------

    /**
     * Public URL for the primary image (or a placeholder when missing).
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

    /**
     * Format price as "От 1 500 ₽" — the admin enters the base price,
     * the public site prefixes it with "От" (starting price).
     */
    protected function priceFormatted(): Attribute
    {
        return Attribute::get(fn (): string => 'От '.number_format($this->price, 0, ',', ' ').' ₽');
    }

    // -----------------------------------------------------------------
    // Scopes
    // -----------------------------------------------------------------

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Публичный сайт (онлайн-бронирование) показывает только услуги с
     * show_on_site = true. Касса ресепшена (Cashier) этот скоуп не
     * применяет — там видны все активные услуги, включая «только для кассы».
     */
    public function scopeVisibleOnSite($query)
    {
        return $query->where('show_on_site', true);
    }
}
