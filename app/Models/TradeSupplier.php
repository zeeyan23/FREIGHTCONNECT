<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradeSupplier extends Model
{
    protected $table = 'trade_suppliers';

    protected $fillable = [
        // Product Requirements
        'marketplace_user_id',
        'product_commodity',
        'product_specifications',
        'looking_for',
        'looking_for_other',
        'available_quantity',
        'unit_of_measurement',
        'origin_country',
        'destination_country',
        'offered_incoterm',
        'additional_requirements',
        'valid_until',
        'minimum_order_quantity',

        // Company Information
        'company_name',
        'country',
        'city',
        'trader_type',
        'trader_type_other',
        'company_website',
        'company_logo',

        // Contact Information
        'contact_person_name',
        'business_email',
        'phone_number',
        'phone_full',
        'phone_dial_code',

        // Trade Member Information
        'is_trade_member',
        'trader_member_account_id',

        // Confirmations
        'information_accuracy_declaration',
        'verification_authorization',

        // Email Verification
        'email_verified',
    ];

    protected function casts(): array
    {
        return [
            'looking_for' => 'array',
            'trader_type' => 'array',
            'available_quantity' => 'decimal:3',
            'minimum_order_quantity' => 'decimal:3',
            'valid_until' => 'date',
            'is_trade_member' => 'boolean',
            'information_accuracy_declaration' => 'boolean',
            'verification_authorization' => 'boolean',
            'email_verified' => 'boolean',
        ];
    }

    public function tradeMemberAccount(): BelongsTo
    {
        return $this->belongsTo(
            TraderMemberAccount::class,
            'trader_member_account_id'
        );
    }

    public function marketplaceUser(): BelongsTo
    {
        return $this->belongsTo(
            MarketplaceUser::class,
            'marketplace_user_id'
        );
    }

    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';

    public function getDisplayStatusAttribute(): string
    {
        if (
            $this->status === self::STATUS_CLOSED ||
            ($this->valid_until && $this->valid_until->isBefore(today()))
        ) {
            return self::STATUS_CLOSED;
        }

        if (
            $this->valid_until &&
            $this->valid_until->lte(today()->addDays(7))
        ) {
            return 'closing_soon';
        }

        return self::STATUS_OPEN;
    }

    /**
     * Check whether new enquiries are allowed.
     */
    public function isAcceptingEnquiries(): bool
    {
        return $this->display_status !== self::STATUS_CLOSED;
    }
}
