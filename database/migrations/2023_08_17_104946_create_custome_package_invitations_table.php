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
        Schema::create('custome_package_invitations', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('contractor_id')->nullable()->constrained('users')->onDelete('cascade');;
            $table->unsignedInteger('package_id')->nullable()->constrained('packages')->onDelete('cascade');;
            $table->unsignedInteger('company_id')->nullable()->constrained('companies')->onDelete('cascade');
            $table->string('invited_email')->nullable();
            $table->string('subject')->nullable();
            $table->string('description')->nullable();
            $table->boolean('is_invited_lint_visit')->default(false);
            $table->timestamps();
            // $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custome_package_invitations');
    }
};
