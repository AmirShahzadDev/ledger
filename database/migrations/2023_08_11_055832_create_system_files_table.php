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
        Schema::create('system_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('generic_table')->nullable();
            $table->string('generic_table_id')->nullable();
            $table->string('company_id')->nullable();
            $table->integer('project_id')->nullable();
            $table->string('rendom_id')->nullable();// this use when file upload before form submittion like drop zone
            $table->string('file_name')->nullable();
            $table->string('original_name')->nullable();
            $table->string('file_path')->nullable();
            $table->decimal('file_size')->nullable();
            $table->string('file_size_unit')->default('MB');
            $table->string('file_type')->nullable();
            $table->string('file_url')->nullable();
            $table->decimal('size')->nullable(); 
            $table->boolean('file_status')->default(false); // Indicater of file linkage
            $table->string('type')->nullable(); // Request and Response 
            $table->string('description')->nullable();
            $table->boolean('is_final_file')->default(false); // Indicater of file is_final_file pdf
            $table->timestamps();
            // $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_files');
    }
};
