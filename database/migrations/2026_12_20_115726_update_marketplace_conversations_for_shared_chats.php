<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Add canonical participant IDs
        |--------------------------------------------------------------------------
        */

        Schema::table('marketplace_conversations', function (Blueprint $table) {
            $table->unsignedBigInteger('user_one_id')->nullable()->after('initiator_id');
            $table->unsignedBigInteger('user_two_id')->nullable()->after('user_one_id');
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Create conversation requirements table
        |--------------------------------------------------------------------------
        */

        Schema::create('marketplace_conversation_requirements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conversation_id')
                ->constrained('marketplace_conversations')
                ->cascadeOnDelete();

            $table->string('requirement_type', 20);
            $table->unsignedBigInteger('requirement_id');

            $table->unsignedBigInteger('requirement_owner_id');

            $table->foreign('requirement_owner_id', 'conv_req_owner_fk')
                ->references('id')
                ->on('marketplace_users')
                ->restrictOnDelete();

            $table->string('deal_status', 20)->default('pending');

            $table->timestamps();

            $table->unique(
                ['conversation_id', 'requirement_type', 'requirement_id'],
                'conversation_requirements_unique'
            );

            $table->index(
                ['requirement_type', 'requirement_id'],
                'conversation_requirements_lookup_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Backfill existing conversations
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () {
            $conversations = DB::table('marketplace_conversations')
                ->orderBy('id')
                ->get();

            foreach ($conversations as $conversation) {
                $ownerId = (int) $conversation->owner_id;
                $initiatorId = (int) $conversation->initiator_id;

                if ($ownerId === $initiatorId) {
                    throw new RuntimeException(
                        "Invalid conversation {$conversation->id}: participants are identical."
                    );
                }

                $userOneId = min($ownerId, $initiatorId);
                $userTwoId = max($ownerId, $initiatorId);

                DB::table('marketplace_conversations')
                    ->where('id', $conversation->id)
                    ->update([
                        'user_one_id' => $userOneId,
                        'user_two_id' => $userTwoId,
                    ]);

                DB::table('marketplace_conversation_requirements')
                    ->insert([
                        'conversation_id' => $conversation->id,
                        'requirement_type' => $conversation->requirement_type,
                        'requirement_id' => $conversation->requirement_id,
                        'requirement_owner_id' => $ownerId,
                        'deal_status' => $conversation->deal_status,
                        'created_at' => $conversation->created_at,
                        'updated_at' => $conversation->updated_at,
                    ]);
            }
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Enforce participant relationships and uniqueness
        |--------------------------------------------------------------------------
        */

        Schema::table('marketplace_conversations', function (Blueprint $table) {
            $table->unsignedBigInteger('user_one_id')->nullable(false)->change();
            $table->unsignedBigInteger('user_two_id')->nullable(false)->change();

            $table->foreign('user_one_id', 'conversations_user_one_fk')
                ->references('id')
                ->on('marketplace_users')
                ->restrictOnDelete();

            $table->foreign('user_two_id', 'conversations_user_two_fk')
                ->references('id')
                ->on('marketplace_users')
                ->restrictOnDelete();

            $table->unique(
                ['user_one_id', 'user_two_id'],
                'marketplace_conversations_participants_unique'
            );
        });
    }

    public function down(): void
    {
        // Intentionally irreversible.
        // Existing conversation data must not be automatically reconstructed.
    }
};
