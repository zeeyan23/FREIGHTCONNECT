
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trade_suppliers', function (Blueprint $table) {

            $table->string('offered_incoterm')
                ->nullable()
                ->after('destination_country');

            $table->date('valid_until')
                ->nullable()
                ->after('additional_requirements');

            $table->decimal('minimum_order_quantity', 15, 3)
                ->nullable()
                ->after('valid_until');

        });
    }

    public function down(): void
    {
        Schema::table('trade_suppliers', function (Blueprint $table) {

            // 

        });
    }
};
