<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketplace_message_attachments', function (Blueprint $table) {

            $table->id();

            $table->foreignId('message_id')
                ->constrained('marketplace_messages')
                ->cascadeOnDelete();

            // Private storage path, not a public URL.
            $table->string('file_path');

            $table->string('original_name');

            $table->string('mime_type', 150);

            $table->unsignedBigInteger('file_size');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        // 
    }
};