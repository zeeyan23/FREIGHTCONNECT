
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Marketplace Users
        |--------------------------------------------------------------------------
        */

        Schema::create('marketplace_users', function (Blueprint $table) {

            $table->id();

            $table->string('name')->nullable();

            $table->string('email')->unique();

            // Reserved for future email/password login.
            $table->string('password')->nullable();

            $table->timestamp('email_verified_at')->nullable();

            // Link to an existing Trade Member account, if applicable.
            $table->foreignId('trader_member_account_id')
                ->nullable()
                ->constrained('trader_member_account')
                ->nullOnDelete();

            $table->timestamp('last_login_at')->nullable();

            $table->rememberToken();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Link Buyer Requirements
        |--------------------------------------------------------------------------
        */

        Schema::table('trade_buyers', function (Blueprint $table) {

            $table->foreignId('marketplace_user_id')
                ->nullable()
                ->after('id')
                ->constrained('marketplace_users')
                ->nullOnDelete();

        });

        /*
        |--------------------------------------------------------------------------
        | Link Seller Requirements
        |--------------------------------------------------------------------------
        */

        Schema::table('trade_suppliers', function (Blueprint $table) {

            $table->foreignId('marketplace_user_id')
                ->nullable()
                ->after('id')
                ->constrained('marketplace_users')
                ->nullOnDelete();

        });

        /*
        |--------------------------------------------------------------------------
        | Migrate Existing Verified Requirements
        |--------------------------------------------------------------------------
        |
        | Existing verified email addresses will receive marketplace accounts.
        | Both buyer and seller requirements with the same email will be
        | associated with the same marketplace user.
        |
        */

        foreach (['trade_buyers', 'trade_suppliers'] as $tableName) {

            $requirements = DB::table($tableName)
                ->where('email_verified', true)
                ->whereNotNull('business_email')
                ->get();

            foreach ($requirements as $requirement) {

                $email = strtolower(trim($requirement->business_email));

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                $user = DB::table('marketplace_users')
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->first();

                if (!$user) {

                    $memberAccountId = $requirement->is_trade_member
                        ? $requirement->trader_member_account_id
                        : null;

                    // Fallback: identify an existing Trade Member by email.
                    if (!$memberAccountId) {

                        $member = DB::table('trader_member_account')
                            ->whereRaw('LOWER(business_email) = ?', [$email])
                            ->first();

                        $memberAccountId = $member?->id;
                    }

                    $userId = DB::table('marketplace_users')
                        ->insertGetId([

                            'name' => $requirement->contact_person_name,

                            'email' => $email,

                            'password' => null,

                            'email_verified_at' => now(),

                            'trader_member_account_id' => $memberAccountId,

                            'created_at' => now(),

                            'updated_at' => now(),

                        ]);

                } else {

                    $userId = $user->id;

                }

                DB::table($tableName)
                    ->where('id', $requirement->id)
                    ->update([
                        'marketplace_user_id' => $userId,
                    ]);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
