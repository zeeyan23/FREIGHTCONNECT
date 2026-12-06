<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trade_suppliers', function (Blueprint $table) {
            $table->string('company_logo')->nullable()->after('company_name');
        });

        Schema::table('trade_buyers', function (Blueprint $table) {
            $table->string('company_logo')->nullable()->after('company_name');
        });
    }

    public function down(): void
    {
        //
    }
};