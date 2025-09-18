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
        Schema::create('daily_report_visitors', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('daily_report_id')->nullable();
            $table->string('visitor_name')->nullable();
            $table->string('representing')->nullable();
            $table->date('visitor_date')->nullable();
            // $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_report_visitors');
    }
};
