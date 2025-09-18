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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('agency_id')->nullable();
            $table->unsignedInteger('agency_contact_person_id')->nullable();
            $table->unsignedInteger('sub_agency_id')->nullable();
            $table->unsignedInteger('sub_agency_contact_person_id')->nullable();

            $table->unsignedInteger('aeor_id')->nullable();
            $table->unsignedInteger('aeor_contact_person_id')->nullable();

            $table->unsignedInteger('company_id')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            
            $table->unsignedInteger('pm_id')->nullable();
            $table->unsignedInteger('supervisor_id')->nullable();
            $table->unsignedInteger('wage_schedule_id')->nullable();
            $table->string('name')->nullable();
            $table->string('contract_type')->nullable();
            $table->string('contract_no')->nullable();
            $table->string('address')->nullable();
            $table->text('description')->nullable();
           
            $table->string('project_representative_email')->nullable();
            $table->string('project_representative_phone')->nullable();
            $table->string('sub_agency_email')->nullable();
            $table->string('sub_agency_phone')->nullable();

            $table->string('aeor_contact_email')->nullable();
            $table->string('aeor_contact_phone')->nullable();

            $table->string('project_status')->nullable();
            $table->date('project_date')->nullable();
            $table->boolean('is_favorit')->default(0);
            $table->timestamps();
            // $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
