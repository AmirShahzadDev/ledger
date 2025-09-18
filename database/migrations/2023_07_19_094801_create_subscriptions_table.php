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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('company_id')->nullable();
            $table->unsignedInteger('package_id');

            $table->boolean('package_billing_monthly')->default(false);
            $table->boolean('package_billing_yearly')->default(false);

            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('coupon_id')->nullable();

            $table->string('type')->nullable();
            $table->string('stripe_id')->nullable();
            $table->string('stripe_status')->nullable();
            $table->string('currency')->nullable();
            $table->double('stripe_price', 8, 2)->nullable();

            $table->timestamp('current_period_start')->nullable();
            $table->timestamp('current_period_end')->nullable();
            $table->timestamp('canceled_at')->nullable();

            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('refunded_at')->nullable()->after('ends_at');

            $table->timestamp('past_due_date')->nullable();
            $table->boolean('needs_renewal')->default(false);

            $table->string('stripe_schedule_id')->nullable()->after('stripe_id');
            $table->unsignedInteger('next_package_id')->nullable();
            $table->string('next_stripe_price_id', 255)->nullable();
            $table->boolean('next_package_billing_monthly')->nullable();
            $table->boolean('next_package_billing_yearly')->nullable();

            $table->string('brand')->nullable();
            $table->string('last_four')->nullable();
            $table->string('receipt_url')->nullable();
            $table->string('payment_instance')->default('stripe');
            $table->timestamp('pending_deletion_at')->nullable();

            $table->boolean('pause_scheduled')->default(false);
            $table->date('pause_start_date')->nullable(); // when the pause actually begins

            $table->string('revenuecat_user_id')->nullable()->unique();
            $table->boolean('is_free_trial')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'stripe_status', 'package_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
