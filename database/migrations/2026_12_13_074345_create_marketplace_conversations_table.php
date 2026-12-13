<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketplace_conversations', function (Blueprint $table) {

            $table->id();

            $table->string('requirement_type', 20);
            $table->unsignedBigInteger('requirement_id');

            $table->foreignId('owner_id')
                ->constrained('marketplace_users')
                ->restrictOnDelete();

            $table->foreignId('initiator_id')
                ->constrained('marketplace_users')
                ->restrictOnDelete();

            $table->string('deal_status', 20)->default('pending');

            $table->timestamp('last_message_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['requirement_type', 'requirement_id', 'initiator_id'],
                'marketplace_conversations_requirement_initiator_unique'
            );

            $table->index(
                ['owner_id', 'last_message_at'],
                'marketplace_conversations_owner_last_message_index'
            );

            $table->index(
                ['initiator_id', 'last_message_at'],
                'marketplace_conversations_initiator_last_message_index'
            );
        });
    }

    public function down(): void
    {
        //
    }
};