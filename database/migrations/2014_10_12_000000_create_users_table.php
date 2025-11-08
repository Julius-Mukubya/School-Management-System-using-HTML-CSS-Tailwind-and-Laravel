<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateUsersTable Migration
 * 
 * This migration creates the users table which stores all user accounts in the system.
 * It includes basic authentication fields and account status tracking.
 * The table serves as the central user management system for all types of users
 * (students, teachers, administrators, etc.)
 */
class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    /**
     * Run the migrations.
     * 
     * Creates the users table with the following columns:
     * - id: Auto-incrementing primary key
     * - username: Unique username for login
     * - email: Unique email address
     * - password: Hashed password string
     * - status: Account status (active/inactive/suspended)
     * - remember_token: For "remember me" functionality
     * - timestamps: created_at and updated_at
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
