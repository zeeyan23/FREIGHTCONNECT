<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketplace_messages', function (Blueprint $table) {

            $table->id();

            $table->foreignId('conversation_id')
                ->constrained('marketplace_conversations')
                ->cascadeOnDelete();

            $table->foreignId('sender_id')
                ->constrained('marketplace_users')
                ->restrictOnDelete();

            // Nullable to support file-only messages.
            $table->text('message')->nullable();

            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index(
                ['conversation_id', 'created_at'],
                'marketplace_messages_conversation_created_index'
            );

        });
    }

    public function down(): void
    {
        //
    }
};