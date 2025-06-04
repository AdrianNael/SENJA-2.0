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
        Schema::create('status_users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
        });

        Schema::create('fungsi_direktorats', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username', 20);
            $table->string('email', 225);
            $table->string('nip', 20)->unique();
            $table->string('phone', 20);
            $table->foreignId('status_user_id')->constrained('status_users');
            $table->foreignId('fungsi_direktorat_id')->constrained('fungsi_direktorats');
            $table->foreignId('role_id')->constrained('roles');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
        Schema::dropIfExists('status_users');
        Schema::dropIfExists('fungsi_direktorats');
        Schema::dropIfExists('roles');
    }
};
