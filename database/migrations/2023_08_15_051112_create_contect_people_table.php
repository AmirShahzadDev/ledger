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
        Schema::create('contect_people', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('company_id')->nullable()->constrained('users')->onDelete('cascade');;
            $table->unsignedInteger('user_id')->nullable();          
            $table->string('generic_table')->nullable(); //agencies/sub_agencies
            $table->unsignedInteger('generic_table_id')->nullable();//agency_id/sub_agency_id
            $table->timestamps();
            // $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contect_people');
    }
};
