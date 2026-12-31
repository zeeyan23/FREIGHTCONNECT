<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('trade_suppliers', 'offered_incoterm')) {
            Schema::table('trade_suppliers', function (Blueprint $table) {
                $table->string('offered_incoterm')
                    ->nullable()
                    ->after('destination_country');
            });
        }

        if (!Schema::hasColumn('trade_suppliers', 'valid_until')) {
            Schema::table('trade_suppliers', function (Blueprint $table) {
                $table->date('valid_until')
                    ->nullable()
                    ->after('additional_requirements');
            });
        }

        if (!Schema::hasColumn('trade_suppliers', 'minimum_order_quantity')) {
            Schema::table('trade_suppliers', function (Blueprint $table) {
                $table->decimal('minimum_order_quantity', 15, 3)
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