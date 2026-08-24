<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * One image in a ContentBlock gallery.
 */
class ContentBlockImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'content_block_id',
        'image_path',
        'caption',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function contentBlock(): BelongsTo
    {
        return $this->belongsTo(ContentBlock::class);
    }

    /**
     * Public URL for the image (falls back to a placeholder).
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->image_path) {
                return asset('img/placeholder.svg');
            }

            return Storage::disk('public')->url($this->image_path);
        });
    }
}
