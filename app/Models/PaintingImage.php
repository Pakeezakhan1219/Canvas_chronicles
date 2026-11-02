<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaintingImage extends Model
{
    protected $fillable = [
        'painting_id', 'image_path', 'alt_text',
        'is_primary', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function painting(): BelongsTo
    {
        return $this->belongsTo(Painting::class);
    }
}
