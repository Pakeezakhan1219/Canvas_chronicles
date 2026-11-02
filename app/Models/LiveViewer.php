<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LiveViewer extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'painting_id', 'visitor_hash', 'last_seen',
    ];

    protected function casts(): array
    {
        return ['last_seen' => 'datetime'];
    }

    public function painting(): BelongsTo
    {
        return $this->belongsTo(Painting::class);
    }
}
