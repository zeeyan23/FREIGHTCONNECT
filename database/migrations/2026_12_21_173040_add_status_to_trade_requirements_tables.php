
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trade_buyers', function (Blueprint $table) {
            $table->string('status', 20)->default('open');
            $table->index(['status', 'valid_until'], 'trade_buyers_status_valid_until_index');
        });

        Schema::table('trade_suppliers', function (Blueprint $table) {
            $table->string('status', 20)->default('open');
            $table->index(['status', 'valid_until'], 'trade_suppliers_status_valid_until_index');
        });
    }

    public function down(): void
    {
        // 
    }
};
