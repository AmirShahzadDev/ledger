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
        Schema::create('rfis', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('project_id')->nullable();
            $table->unsignedInteger('answered_by_id')->nullable();       //created by id 
            $table->unsignedInteger('submitted_by_id')->nullable();      //submmitted by id
            $table->string('title')->nullable();
            $table->date('rfi_date')->nullable();
            $table->text('rfi_question')->nullable();
            $table->string('rfi_drawing')->nullable();
            $table->string('response_text')->nullable();
            
            $table->boolean('time_impact')->default(true);
            $table->timestamps();
            // $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rfis');
    }
};
