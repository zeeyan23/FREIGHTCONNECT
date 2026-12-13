<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketplaceMessageAttachment extends Model
{
    protected $fillable = [
        'message_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(MarketplaceMessage::class, 'message_id');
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