
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trade_member_password_setups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('trade_member_credential_id')
                ->constrained('trade_member_credentials')
                ->cascadeOnDelete();

            $table->string('token_hash', 64)->unique();

            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();

            $table->timestamps();

            $table->index(
                ['trade_member_credential_id', 'expires_at'],
                'tmps_credential_expiry_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_member_password_setups');
    }
};
