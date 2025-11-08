<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateRolesTable Migration
 * 
 * This migration creates the roles table which defines different user roles
 * in the system such as administrator, teacher, student, etc.
 * Roles are used for authorization and access control throughout the application.
 */
class CreateRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    /**
     * Run the migrations.
     * 
     * Creates the roles table with the following columns:
     * - id: Auto-incrementing primary key
     * - role_name: Unique name identifier for the role
     * - description: Optional description of the role's purpose
     * - timestamps: created_at and updated_at
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('role_name')->unique();
            $table->text('description')->nullable();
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
        Schema::dropIfExists('roles');
    }
}
