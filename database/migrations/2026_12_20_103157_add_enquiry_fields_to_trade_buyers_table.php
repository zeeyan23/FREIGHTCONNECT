
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trade_buyers', function (Blueprint $table) {

            $table->string('preferred_incoterm')
                ->nullable()
                ->after('country_of_supply');

            $table->date('valid_until')
                ->nullable()
                ->after('additional_requirements');

            $table->string('contact_sharing_preference')
                ->nullable()
                ->after('valid_until');

        });
    }

    public function down(): void
    {
        Schema::table('trade_buyers', function (Blueprint $table) {

            //

        });
    }
};
