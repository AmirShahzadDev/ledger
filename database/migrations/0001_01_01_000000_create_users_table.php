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
        // Schema::create('users', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name');
        //     $table->string('email')->unique();
        //     $table->timestamp('email_verified_at')->nullable();
        //     $table->string('password');
        //     $table->rememberToken();
        //     $table->timestamps();
        // });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('under_authority')->nullable();
            $table->foreignId('company_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('old_password')->nullable();
            $table->string('folder_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('position')->nullable();
            $table->string('file_url')->nullable();
            $table->string('color')->nullable();
            $table->string('user_type')->nullable();
            $table->double('storage_consumed')->default(0);
            $table->integer('status')->default(1);

            $table->string('verification_token')->nullable();
            $table->enum('is_agency_created', ['yes', 'no'])->default('no');
            $table->double('storage')->nullable();
            $table->string('unit')->nullable();
            $table->string('storage_limit_in_gb')->nullable();

            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->string('timezone')->default('America/New_York');
            $table->boolean('has_used_free_trial')->default(false);
            $table->timestamp('pending_deletion_at')->nullable();
            
            $table->rememberToken();
            $table->timestamps();
            $table->index(['under_authority', 'email']);
        });
  
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
