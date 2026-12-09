<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketplaceUser extends Authenticatable
{
    protected $table = 'marketplace_users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at',
        'trader_member_account_id',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Buyer requirements belonging to this user.
     */
    public function buyerRequirements(): HasMany
    {
        return $this->hasMany(
            TradeBuyer::class,
            'marketplace_user_id'
        );
    }

    /**
     * Seller requirements belonging to this user.
     */
    public function sellerRequirements(): HasMany
    {
        return $this->hasMany(
            TradeSupplier::class,
            'marketplace_user_id'
        );
    }

    /**
     * Associated Trade Member account.
     */
    public function tradeMemberAccount(): BelongsTo
    {
        return $this->belongsTo(
            TraderMemberAccount::class,
            'trader_member_account_id'
        );
    }

    /**
     * Check whether this user is an approved Trade Member.
     */
    public function isTradeMember(): bool
    {
        return $this->tradeMemberAccount()
            ->whereRaw('LOWER(application_status) = ?', ['approved'])
            ->exists();
    }
}
