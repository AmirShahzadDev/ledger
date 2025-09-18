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

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->float('monthly_price')->nullable(); // New field for monthly price
            $table->float('annual_price')->nullable(); // New field for annual price
            $table->text('description')->nullable();
            $table->string('status')->default('Active');
            $table->double('storage')->nullable();
            $table->string('unit')->nullable();
            $table->double('total_storage')->nullable();
            $table->string('package_type')->default('regular'); // 'regular' or 'coupon'
            $table->integer('device_limit')->nullable(); // New field for device limit

            // Stripe Fields
            $table->string('stripe_product_id')->nullable();
            $table->string('stripe_monthly_price_id')->nullable();
            $table->string('stripe_annual_price_id')->nullable();
            $table->boolean('is_monthly')->default(false); // Indicates if the package has a monthly price
            $table->boolean('is_yearly')->default(false); // Indicates if the package has an annual price
            $table->boolean('is_trial')->default(false); // Indicates if the package has a trial period

            $table->json('features')->nullable()->after('description');
            $table->integer('team_members')->nullable();

            $table->timestamps();
            $table->index(['name', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
