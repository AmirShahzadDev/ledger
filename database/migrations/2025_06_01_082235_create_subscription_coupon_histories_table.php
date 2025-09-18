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
        Schema::create('subscription_coupon_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id');
            $table->foreignId('coupon_id')->nullable();
            $table->string('stripe_coupon_id')->nullable();
            $table->foreignId('package_id')->nullable();
            $table->boolean('is_monthly')->nullable()->default(false);
            $table->boolean('is_yearly')->nullable()->default(false);
            $table->decimal('discount_amount', 10, 2)->default(0.00);
            $table->string('action')->comment('e.g., initial, upgrade, downgrade');
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_coupon_histories');
    }
};
