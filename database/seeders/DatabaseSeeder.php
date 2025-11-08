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
            RoleSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
            AcademicYearSeeder::class,
            TermSeeder::class,
            ClassSeeder::class,
            SectionSeeder::class,
            SubjectSeeder::class,
            SettingSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('🎉 All seeders completed successfully!');
        $this->command->newLine();
        $this->command->info('📊 Database Summary:');
        $this->command->info('   - 9 Roles created');
        $this->command->info('   - 55+ Permissions created');
        $this->command->info('   - 7 Default users created');
        $this->command->info('   - 2 Academic years created');
        $this->command->info('   - 3 Terms created');
        $this->command->info('   - 14 Classes created');
        $this->command->info('   - 42 Sections created');
        $this->command->info('   - 18 Subjects created');
        $this->command->info('   - 35+ System settings created');

    }
}
