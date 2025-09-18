<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscription_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('package_id');
            $table->unsignedBigInteger('previous_package_id');
            $table->unsignedBigInteger('new_package_id');
            $table->string('subscription_package_type')->nullable();
            $table->string('stripe_id')->nullable();
            $table->string('stripe_status')->nullable();
            $table->double('stripe_price',8,2)->nullable();
            $table->string('receipt_url')->nullable();
            $table->string('brand')->nullable();
            $table->string('last_four')->nullable();
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->integer('total_days')->nullable();
            $table->integer('days_used')->nullable();
            $table->integer('days_remaining')->nullable();
            $table->decimal('amount_refunded', 8, 2)->nullable();
            $table->decimal('amount_used', 8, 2)->nullable();
            $table->string('action')->default('upgrade'); // upgrade, downgrade, cancel, etc.
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_histories');
    }
};
