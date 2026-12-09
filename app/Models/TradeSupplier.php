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
        'additional_requirements',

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
            'is_trade_member' => 'boolean',
            'information_accuracy_declaration' => 'boolean',
            'verification_authorization' => 'boolean',
            'email_verified' => 'boolean',
        ];
    }

    /**
     * Associated Trade Member Account
     */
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
}
