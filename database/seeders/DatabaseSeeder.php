<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TermSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\ClassSeeder;
use Database\Seeders\SectionSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\SubjectSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\AcademicYearSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('🌱 Starting database seeding...');
        $this->command->newLine();

         $this->call([
            // Core system setup
            RoleSeeder::class,
            PermissionSeeder::class,
            SettingSeeder::class,
            
            // Academic structure
            AcademicYearSeeder::class,
            TermSeeder::class,
            ClassSeeder::class,
            SectionSeeder::class,
            SubjectSeeder::class,
            
            // Users and staff
            UserSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
            ParentGuardianSeeder::class,
            
            // Fee management
            FeeStructureSeeder::class,
            StudentFeeSeeder::class,
            PaymentSeeder::class,
            
            // Academic operations
            ClassAssignmentSeeder::class,
            AssessmentSeeder::class,
            GradeSeeder::class,
            TimetableSeeder::class,
            AttendanceSeeder::class,
            
            // Library
            LibraryBookSeeder::class,
            BookIssueSeeder::class,
            
            // Communications and events
            AnnouncementSeeder::class,
            EventSeeder::class,
            ExpenseSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('🎉 All seeders completed successfully!');
        $this->command->newLine();
        $this->command->info('📊 Database Summary:');
        $this->command->info('   - Roles & Permissions configured');
        $this->command->info('   - Academic structure created (Classes, Sections, Subjects)');
        $this->command->info('   - Users: Admin, Teachers, Students with accounts');
        $this->command->info('   - Parent/Guardian records linked to students');
        $this->command->info('   - Fee structures and payment records');
        $this->command->info('   - Class assignments and timetables');
        $this->command->info('   - Assessments and grades');
        $this->command->info('   - Attendance records (last 30 days)');
        $this->command->info('   - Library books and issue records');
        $this->command->info('   - Announcements, events, and expenses');
        $this->command->newLine();
        $this->command->info('🔑 Default Login Credentials (Password: password123):');
        $this->command->info('   Super Admin: superadmin@school.com');
        $this->command->info('   Admin: admin@school.com');
        $this->command->info('   Principal: principal@school.com');
        $this->command->info('   Bursar: bursar@school.com');
        $this->command->info('   Teacher: teacher1@school.com');
        $this->command->info('   Librarian: librarian@school.com');
        $this->command->info('   Accountant: accountant@school.com');
        $this->command->info('   Students: [firstname].[lastname][number]@student.school.com');
        $this->command->info('   Teachers: [firstname].[lastname]@teacher.school.com');

    }
}
