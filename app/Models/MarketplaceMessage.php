<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketplaceMessage extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'message',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(MarketplaceConversation::class, 'conversation_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(MarketplaceUser::class, 'sender_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MarketplaceMessageAttachment::class, 'message_id');
    }

    public function ownedConversations(): HasMany
    {
        return $this->hasMany(MarketplaceConversation::class, 'owner_id');
    }

    public function initiatedConversations(): HasMany
    {
        return $this->hasMany(MarketplaceConversation::class, 'initiator_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(MarketplaceMessage::class, 'sender_id');
    }
    
}