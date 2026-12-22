
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trade_suppliers', function (Blueprint $table) {

            $table->id();

            // Product Requirements
            $table->string('product_commodity');
            $table->text('product_specifications')->nullable();

            $table->json('looking_for')->nullable();
            $table->string('looking_for_other')->nullable();

            $table->decimal('available_quantity', 15, 3)->nullable();
            $table->string('unit_of_measurement')->nullable();

            $table->string('origin_country')->nullable();
            $table->string('destination_country')->nullable();

            $table->string('offered_incoterm')->nullable();

            $table->text('additional_requirements')->nullable();

            $table->date('valid_until')->nullable();
            $table->decimal('minimum_order_quantity', 15, 3)->nullable();

            // Company Information
            $table->string('company_name')->nullable();
            $table->string('company_logo')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();

            $table->json('trader_type')->nullable();
            $table->string('trader_type_other')->nullable();

            $table->string('company_website')->nullable();

            // Contact Information
            $table->string('contact_person_name')->nullable();
            $table->string('business_email')->index();

            $table->string('phone_number')->nullable();
            $table->string('phone_full')->nullable();
            $table->string('phone_dial_code')->nullable();

            // Trade Member Information
            $table->boolean('is_trade_member')->default(false);

            $table->foreignId('trader_member_account_id')
                ->nullable()
                ->constrained('trader_member_account')
                ->nullOnDelete();

            // Confirmations
            $table->boolean('information_accuracy_declaration')
                ->default(false);

            $table->boolean('verification_authorization')
                ->default(false);

            // Email Verification
            $table->boolean('email_verified')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_suppliers');
    }
};
