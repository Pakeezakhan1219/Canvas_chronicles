<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'painting_id',
        'user_id',
        'guest_name',
        'email',
        'rating',
        'comment',
        'status',
        'ip_hash',
        'admin_reply',
        'admin_id',
        'admin_replied_at',
    ];
    protected $casts = [
    'admin_replied_at' => 'datetime',
];

    public function painting(): BelongsTo
    {
        return $this->belongsTo(Painting::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
