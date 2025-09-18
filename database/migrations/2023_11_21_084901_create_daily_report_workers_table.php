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
        Schema::create('daily_report_workers', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('daily_report_id')->nullable();
            $table->unsignedInteger('sub_contractor_id')->nullable();
            $table->string('total_workers')->nullable();
            $table->string('trade')->nullable();
            $table->longText('work_description')->nullable(); // i add recently
            // $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_report_workers');
    }
};
