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
        Schema::create('submittals', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('submittal_section_id')->nullable();
            $table->unsignedInteger('project_id')->nullable();
            $table->unsignedInteger('company_id')->nullable();
            $table->unsignedInteger('directory_id')->nullable();
            $table->unsignedInteger('submitted_by')->nullable();
            $table->string('submittal_name')->nullable();
            $table->string('due_date')->nullable();
            $table->string('version')->nullable();
            $table->string('item_no')->nullable();
            $table->text('specification')->nullable();
            $table->text('reference')->nullable();
            $table->string('trade_name')->nullable();
            $table->text('descrption')->nullable();
            $table->text('response')->nullable();
            $table->string('status')->default('Pending');
            $table->boolean('is_reminder_need')->default(false);
            $table->boolean('is_reminder_send')->default(false);
            // $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submittals');
    }
};
