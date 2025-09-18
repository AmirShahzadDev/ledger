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
        Schema::create('rfi_cost_impacts', function (Blueprint $table) {
            $table->id();    
            $table->string('rfi_id')->nullable();
            $table->boolean('worked_stopped')->default(true);
            $table->boolean('additional_cost')->default(true);
            $table->boolean('no_cost')->default(true);//number of cost
            $table->boolean('credit')->default(true);
            // $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rfi_cost_impacts');
    }
};
