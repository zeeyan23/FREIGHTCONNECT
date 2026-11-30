<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trade_suppliers', function (Blueprint $table) {
            $table->json('looking_for')->nullable()->change();
        });

        Schema::table('trade_buyers', function (Blueprint $table) {
            $table->json('looking_for')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('trade_suppliers', function (Blueprint $table) {
            $table->string('looking_for')->nullable()->change();
        });

        Schema::table('trade_buyers', function (Blueprint $table) {
            $table->string('looking_for')->nullable()->change();
        });
    }
};