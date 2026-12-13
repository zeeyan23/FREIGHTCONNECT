<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketplaceConversation extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'requirement_type',
        'requirement_id',
        'owner_id',
        'initiator_id',
        'deal_status',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(MarketplaceUser::class, 'owner_id');
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(MarketplaceUser::class, 'initiator_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(MarketplaceMessage::class, 'conversation_id');
    }

    public function latestMessage(): HasMany
    {
        return $this->hasMany(MarketplaceMessage::class, 'conversation_id')
            ->latestOfMany();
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