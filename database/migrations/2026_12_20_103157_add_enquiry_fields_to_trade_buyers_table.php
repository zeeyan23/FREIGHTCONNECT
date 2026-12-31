<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('trade_buyers', 'preferred_incoterm')) {
            Schema::table('trade_buyers', function (Blueprint $table) {
                $table->string('preferred_incoterm')
                    ->nullable()
                    ->after('country_of_supply');
            });
        }

        if (!Schema::hasColumn('trade_buyers', 'valid_until')) {
            Schema::table('trade_buyers', function (Blueprint $table) {
                $table->date('valid_until')
                    ->nullable()
                    ->after('additional_requirements');
            });
        }

        if (!Schema::hasColumn('trade_buyers', 'contact_sharing_preference')) {
            Schema::table('trade_buyers', function (Blueprint $table) {
                $table->string('contact_sharing_preference')
                    ->nullable()
                    ->after('valid_until');
            });
        }
    }

    public function down(): void
    {
        // Intentionally left empty.
    }
};