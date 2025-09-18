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
        Schema::create('material_list_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('material_list_id')->nullable();
            $table->string('item')->nullable();
            $table->string('quantity')->nullable();
            $table->timestamps();

            // Foreign key constraint
            // $table->foreign('material_list_id')->references('id')->on('material_lists')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_list_items');
    }
};
