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
        Schema::create('cloud_bucket_trees', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('company_id')->nullable();
            
            $table->bigInteger('parent_id')->nullable();
            $table->bigInteger('project_id')->nullable();
            $table->string('folder_name')->nullable();
            // $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cloud_bucket_trees');
    }
};
