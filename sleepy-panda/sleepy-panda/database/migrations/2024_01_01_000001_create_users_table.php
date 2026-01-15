<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Database: sleepypanda
     * Table: users
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email', 255)->nullable();
            $table->string('hashed_password', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->string('reset_token', 255)->nullable();
            
            $table->unique('email');
            $table->index('email', 'ide_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
