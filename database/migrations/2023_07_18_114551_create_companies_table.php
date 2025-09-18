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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->foreignId('contractor_id')->nullable();
            $table->boolean('status')->default(1);
            $table->boolean('is_block')->default(0);
            $table->integer('number_of_project_per_year')->default(0);
            $table->integer('size_of_team')->default(0);
            $table->string('average_construction_project_value')->nullable();
            $table->string('external_bucket_folder')->unique()->nullable();
            
            $table->timestamps();

            $table->index(['contractor_id','email']);
            // $table->softDeletes();

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
