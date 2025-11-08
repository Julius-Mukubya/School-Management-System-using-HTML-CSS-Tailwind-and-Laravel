<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CreateStudentsTable Migration
 * 
 * This migration creates the students table which stores all student information.
 * The table maintains both personal and academic information for each student,
 * including their enrollment details, class assignments, and current status.
 * It links to the users table for authentication and to classes and sections
 * for academic organization.
 */
class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    /**
     * Run the migrations.
     * 
     * Creates the students table with the following columns:
     * - id: Auto-incrementing primary key
     * - user_id: Foreign key to users table (nullable for flexibility)
     * - admission_number: Unique identifier for the student
     * - first_name: Student's first name
     * - last_name: Student's last name
     * - date_of_birth: Student's birth date
     * - gender: Student's gender (male/female/other)
     * - address: Student's residential address (optional)
     * - parent_contact: Contact information for parent/guardian
     * - enrollment_date: Date when student was enrolled
     * - class_id: Foreign key to classes table
     * - section_id: Foreign key to sections table
     * - status: Current enrollment status (active/inactive/graduated/transferred)
     * - timestamps: created_at and updated_at
     *
     * Foreign key constraints:
     * - user_id: Set null on delete
     * - class_id: Set null on delete
     * - section_id: Set null on delete
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('admission_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->text('address')->nullable();
            $table->string('parent_contact')->nullable();
            $table->date('enrollment_date');
            $table->foreignId('class_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('section_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('status', ['active', 'inactive', 'graduated', 'transferred'])->default('active');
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
        Schema::dropIfExists('students');
    }
}
