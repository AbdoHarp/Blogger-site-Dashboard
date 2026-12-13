<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The project used to create both "password_resets" (Laravel 9) and
 * "password_reset_tokens" (Laravel 10+). Only the latter is used.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('password_resets');
    }

    public function down(): void
    {
        Schema::create('password_resets', function (Blueprint $table) {
            $table->string('email')->index();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }
};
