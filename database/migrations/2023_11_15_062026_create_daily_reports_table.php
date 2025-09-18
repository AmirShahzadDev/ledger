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
        Schema::create('daily_reports', function (Blueprint $table) {

            $table->id();
            $table->unsignedInteger('company_id')->nullable();
            $table->unsignedInteger('project_id')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->date('date')->nullable();
            $table->string('title')->nullable();
            $table->string('weather')->nullable();
            $table->string('weather_scale')->nullable();
            // $table->string('country')->nullable();
            // $table->string('city')->nullable();
            $table->string('weather_address')->nullable();
            $table->string('weather_condition')->nullable();
            $table->string('description')->nullable();
            // $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_reports');
    }
};
