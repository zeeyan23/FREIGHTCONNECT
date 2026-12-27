<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketplaceConversationRequirement extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_AWAITING_CONFIRMATION = 'awaiting_confirmation';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_CANCELLATION_PENDING = 'cancellation_pending';

    protected $fillable = [
        'conversation_id',
        'requirement_type',
        'requirement_id',
        'requirement_owner_id',
        'deal_status',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(
            MarketplaceConversation::class,
            'conversation_id'
        );
    }

    public function requirementOwner(): BelongsTo
    {
        return $this->belongsTo(
            MarketplaceUser::class,
            'requirement_owner_id'
        );
    }
}
