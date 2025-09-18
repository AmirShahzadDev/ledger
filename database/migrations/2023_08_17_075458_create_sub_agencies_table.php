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
        Schema::create('sub_agencies', function (Blueprint $table) {
            $table->id();
            // $table->unsignedInteger('agency_id')->nullable()->constrained('agencies')->onDelete('cascade');
            // $table->foreignId('company_id')->nullable()->constrained('users')->onDelete('cascade');   
            $table->unsignedInteger('agency_id')->nullable();
            $table->foreignId('company_id')->nullable();  
            $table->string('name')->nullable(); 
            $table->string('address')->nullable(); 
            // $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_agencies');
    }
};
