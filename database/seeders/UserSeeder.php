<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Super Admin
        $superAdmin = User::create([
            'username' => 'superadmin',
            'email' => 'superadmin@school.com',
            'password' => Hash::make('password123'),
            'status' => 'active'
        ]);
        $superAdminRole = Role::where('role_name', 'Super Admin')->first();
        if ($superAdminRole) {
            $superAdmin->roles()->attach($superAdminRole);
        }

        // Create Admin
        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@school.com',
            'password' => Hash::make('password123'),
            'status' => 'active'
        ]);
        $adminRole = Role::where('role_name', 'Admin')->first();
        if ($adminRole) {
            $admin->roles()->attach($adminRole);
        }

        // Create Principal
        $principal = User::create([
            'username' => 'principal',
            'email' => 'principal@school.com',
            'password' => Hash::make('password123'),
            'status' => 'active'
        ]);
        $principalRole = Role::where('role_name', 'Principal')->first();
        if ($principalRole) {
            $principal->roles()->attach($principalRole);
        }

        // Create Bursar
        $bursar = User::create([
            'username' => 'bursar',
            'email' => 'bursar@school.com',
            'password' => Hash::make('password123'),
            'status' => 'active'
        ]);
        $bursarRole = Role::where('role_name', 'Bursar')->first();
        if ($bursarRole) {
            $bursar->roles()->attach($bursarRole);
        }

        // Create Sample Teacher
        $teacher = User::create([
            'username' => 'teacher1',
            'email' => 'teacher1@school.com',
            'password' => Hash::make('password123'),
            'status' => 'active'
        ]);
        $teacherRole = Role::where('role_name', 'Teacher')->first();
        if ($teacherRole) {
            $teacher->roles()->attach($teacherRole);
        }

        // Create Librarian
        $librarian = User::create([
            'username' => 'librarian',
            'email' => 'librarian@school.com',
            'password' => Hash::make('password123'),
            'status' => 'active'
        ]);
        $librarianRole = Role::where('role_name', 'Librarian')->first();
        if ($librarianRole) {
            $librarian->roles()->attach($librarianRole);
        }

        // Create Accountant
        $accountant = User::create([
            'username' => 'accountant',
            'email' => 'accountant@school.com',
            'password' => Hash::make('password123'),
            'status' => 'active'
        ]);

        $accountantRole = Role::where('role_name', 'Accountant')->first();
        if ($accountantRole) {
            $accountant->roles()->attach($accountantRole);
        }

        $this->command->info('✓ Users seeded successfully!');
        $this->command->newLine();
        $this->command->info('=== Default Login Credentials ===');
        $this->command->info('Super Admin - Email: superadmin@school.com, Password: password123');
        $this->command->info('Admin - Email: admin@school.com, Password: password123');
        $this->command->info('Principal - Email: principal@school.com, Password: password123');
        $this->command->info('Bursar - Email: bursar@school.com, Password: password123');
        $this->command->info('Teacher - Email: teacher1@school.com, Password: password123');
        $this->command->info('Librarian - Email: librarian@school.com, Password: password123');
        $this->command->info('Accountant - Email: accountant@school.com, Password: password123');
    }
}
