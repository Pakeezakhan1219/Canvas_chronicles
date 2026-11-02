<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatConversation extends Model
{
    protected $fillable = [
        'user_id',
        'guest_token',
        'guest_name',
        'guest_email',
        'status',
        'last_message_at',
        'last_read_by_admin_at',
        'last_read_by_customer_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'last_read_by_admin_at' => 'datetime',
        'last_read_by_customer_at' => 'datetime',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}