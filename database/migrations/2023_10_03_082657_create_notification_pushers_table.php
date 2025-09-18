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
        Schema::create('notification_pushers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('from_user_id')->nullable();
            $table->bigInteger('project_id')->nullable();
            $table->json('to_user_id')->nullable(); // Define a nullable JSON column
            $table->json('seen_user_id')->nullable(); // Define a nullable JSON column
            $table->integer('params')->default(0)->nullable();
            $table->string('type')->nullable();
            $table->string('route')->nullable();
            // $table->string('message')->nullable();
            $table->text('message')->nullable();
            $table->integer('is_appear')->default(0)->nullable(); // ON MENU OPEN
            $table->integer('is_seen')->default(0)->nullable();   // ON HOVER
            $table->integer('is_visit')->default(0)->nullable();  // ONCLICK
            $table->json('is_toasted')->nullable();
            $table->timestamps();
            // $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_pushers');
    }
};
