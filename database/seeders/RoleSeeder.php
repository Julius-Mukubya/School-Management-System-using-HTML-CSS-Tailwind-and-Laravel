<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $roles = [
            [
                'role_name' => 'Super Admin',
                'description' => 'Full system access with all permissions'
            ],
            [
                'role_name' => 'Admin',
                'description' => 'Administrative access to manage school operations'
            ],
            [
                'role_name' => 'Principal',
                'description' => 'School principal with oversight responsibilities'
            ],
            [
                'role_name' => 'Teacher',
                'description' => 'Teaching staff member'
            ],
            [
                'role_name' => 'Student',
                'description' => 'Enrolled student'
            ],
            [
                'role_name' => 'Parent',
                'description' => 'Parent or guardian of a student'
            ],
            [
                'role_name' => 'Bursar',
                'description' => 'Financial officer managing school finances'
            ],
            [
                'role_name' => 'Librarian',
                'description' => 'Library staff managing book inventory'
            ],
            [
                'role_name' => 'Accountant',
                'description' => 'Accounting staff managing financial records'
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        $this->command->info('✓ Roles seeded successfully!');
    }
}
