<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class QuickDemoSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🌱 Starting quick demo seeding...');
        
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
            
            // Essential demo data only
            LibraryBookSeeder::class,
            AnnouncementSeeder::class,
            EventSeeder::class,
            ExpenseSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('🎉 Quick demo seeding completed!');
        $this->command->newLine();
        $this->command->info('🔑 Login with: admin@school.com | password123');
    }
}