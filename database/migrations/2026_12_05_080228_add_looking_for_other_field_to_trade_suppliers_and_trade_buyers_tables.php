<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trade_suppliers', function (Blueprint $table) {
            $table->string('looking_for_other')->nullable()->after('looking_for');
        });

        Schema::table('trade_buyers', function (Blueprint $table) {
            $table->string('looking_for_other')->nullable()->after('looking_for');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
