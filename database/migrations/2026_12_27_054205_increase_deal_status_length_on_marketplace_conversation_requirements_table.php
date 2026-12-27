<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marketplace_conversation_requirements', function (Blueprint $table) {
            $table->string('deal_status', 30)
                ->default('pending')
                ->change();
        });
    }

    public function down(): void
    {
        // 
    }
};