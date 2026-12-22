
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marketplace_conversations', function (Blueprint $table) {
            $table->dropForeign('conversations_user_one_fk');
            $table->dropForeign('conversations_user_two_fk');

            $table->dropUnique('marketplace_conversations_participants_unique');

            // Individual indexes support the foreign keys.
            $table->index('user_one_id', 'conversations_user_one_index');
            $table->index('user_two_id', 'conversations_user_two_index');

            // Restore foreign keys.
            $table->foreign('user_one_id', 'conversations_user_one_fk')
                ->references('id')
                ->on('marketplace_users')
                ->restrictOnDelete();

            $table->foreign('user_two_id', 'conversations_user_two_fk')
                ->references('id')
                ->on('marketplace_users')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Intentionally irreversible.
    }
};
