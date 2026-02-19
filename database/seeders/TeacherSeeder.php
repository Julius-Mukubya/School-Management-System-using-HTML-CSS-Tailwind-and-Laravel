<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding teachers...');

        $teachers = [
            ['first_name' => 'Amina', 'last_name' => 'Yusuf', 'qualification' => 'B.Ed Mathematics', 'specialization' => 'Mathematics'],
            ['first_name' => 'Chidi', 'last_name' => 'Okafor', 'qualification' => 'M.Sc Physics', 'specialization' => 'Physics'],
            ['first_name' => 'Fatima', 'last_name' => 'Bello', 'qualification' => 'B.A English', 'specialization' => 'English Language'],
            ['first_name' => 'Oluwaseun', 'last_name' => 'Adeyemi', 'qualification' => 'B.Sc Chemistry', 'specialization' => 'Chemistry'],
            ['first_name' => 'Ibrahim', 'last_name' => 'Sani', 'qualification' => 'B.Sc Biology', 'specialization' => 'Biology'],
            ['first_name' => 'Grace', 'last_name' => 'Eze', 'qualification' => 'B.A History', 'specialization' => 'History'],
            ['first_name' => 'Ahmed', 'last_name' => 'Musa', 'qualification' => 'B.Sc Computer Science', 'specialization' => 'Computer Science'],
            ['first_name' => 'Ngozi', 'last_name' => 'Nwosu', 'qualification' => 'B.A Geography', 'specialization' => 'Geography'],
        ];

        $employeeId = 1001;

        foreach ($teachers as $teacherData) {
            $username = strtolower($teacherData['first_name'] . '.' . $teacherData['last_name']);
            $user = User::create([
                'username' => $username,
                'email' => $username . '@teacher.school.com',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]);

            $user->roles()->attach(3); // Teacher role ID

            Teacher::create([
                'user_id' => $user->id,
                'employee_id' => 'TCH' . str_pad($employeeId++, 4, '0', STR_PAD_LEFT),
                'first_name' => $teacherData['first_name'],
                'last_name' => $teacherData['last_name'],
                'date_of_birth' => now()->subYears(rand(25, 55))->subDays(rand(1, 365)),
                'qualification' => $teacherData['qualification'],
                'specialization' => $teacherData['specialization'],
                'hire_date' => now()->subMonths(rand(6, 60)),
                'phone' => '+234' . rand(7000000000, 9999999999),
                'address' => $this->getRandomAddress(),
            ]);
        }

        $this->command->info('✓ Created ' . count($teachers) . ' teachers');
    }

    private function getRandomAddress()
    {
        $addresses = [
            '12 Teachers Estate, Kaduna',
            '45 GRA, Lagos',
            '78 Sabon Gari, Kano',
            '23 Bodija, Ibadan',
            '56 Wuse 2, Abuja',
            '89 Old GRA, Port Harcourt',
            '34 Independence Layout, Enugu',
            '67 Rayfield, Jos'
        ];
        return $addresses[array_rand($addresses)];
    }
}
