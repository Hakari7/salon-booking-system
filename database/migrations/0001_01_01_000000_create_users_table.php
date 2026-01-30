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
        Schema::create('users', function (Blueprint $table) {
        $table->id('user_id');
        $table->string('name', 100);
        $table->string('nickname', 100)->nullable();
        $table->string('email')->unique();
        $table->string('phone', 20)->nullable();
        $table->string('role', 30)->default('user');
        $table->string('address', 255)->nullable();
        $table->text('profile')->nullable();
        $table->string('password')->nullable();
        $table->string('provider')->default('adminlogin');
        $table->string('provider_id')->nullable();
        $table->text('provider_token')->nullable();

        $table->timestamp('email_verified_at')->nullable();
        $table->rememberToken();
        $table->timestamps();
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
