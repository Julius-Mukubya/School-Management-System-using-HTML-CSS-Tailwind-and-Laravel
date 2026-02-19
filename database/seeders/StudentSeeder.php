<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use App\Models\ClassModel;
use App\Models\Section;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding students...');

        $classes = ClassModel::with('sections')->get();
        $studentNumber = 1001;

        foreach ($classes as $class) {
            foreach ($class->sections as $section) {
                // Create 5 students per section
                $studentsCount = 5;
                
                for ($i = 1; $i <= $studentsCount; $i++) {
                    $firstName = $this->getRandomFirstName();
                    $lastName = $this->getRandomLastName();
                    $admissionNumber = 'STU' . str_pad($studentNumber++, 4, '0', STR_PAD_LEFT);
                    
                    // Create user account
                    $username = strtolower($firstName . '.' . $lastName . $studentNumber);
                    $user = User::create([
                        'username' => $username,
                        'email' => $username . '@student.school.com',
                        'password' => Hash::make('password'),
                        'status' => 'active',
                    ]);
                    
                    // Assign student role
                    $user->roles()->attach(5); // Student role ID
                    
                    // Create student record
                    Student::create([
                        'user_id' => $user->id,
                        'admission_number' => $admissionNumber,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'date_of_birth' => now()->subYears(rand(6, 18))->subDays(rand(1, 365)),
                        'gender' => rand(0, 1) ? 'Male' : 'Female',
                        'address' => $this->getRandomAddress(),
                        'parent_contact' => '+234' . rand(7000000000, 9999999999),
                        'enrollment_date' => now()->subMonths(rand(1, 24)),
                        'class_id' => $class->id,
                        'section_id' => $section->id,
                        'status' => 'active'
                    ]);
                }
            }
        }

        $totalStudents = Student::count();
        $this->command->info("✓ Created {$totalStudents} students");
    }

    private function getRandomFirstName()
    {
        $names = [
            'Aisha', 'Fatima', 'Zainab', 'Hauwa', 'Amina', 'Khadija', 'Maryam', 'Halima',
            'Ibrahim', 'Muhammad', 'Abdullahi', 'Usman', 'Ahmad', 'Yusuf', 'Musa', 'Suleiman',
            'Blessing', 'Grace', 'Faith', 'Joy', 'Peace', 'Hope', 'Mercy', 'Patience',
            'David', 'Daniel', 'Samuel', 'Emmanuel', 'Joseph', 'Benjamin', 'Michael', 'James'
        ];
        return $names[array_rand($names)];
    }

    private function getRandomLastName()
    {
        $names = [
            'Bello', 'Sani', 'Garba', 'Musa', 'Aliyu', 'Umar', 'Hassan', 'Abubakar',
            'Okafor', 'Eze', 'Nwosu', 'Okonkwo', 'Okeke', 'Chukwu', 'Onyeka', 'Emeka',
            'Adeyemi', 'Ogunleye', 'Adebayo', 'Oluwaseun', 'Adeola', 'Babatunde', 'Olumide',
            'Williams', 'Johnson', 'Brown', 'Davis', 'Wilson', 'Anderson', 'Thomas', 'Moore'
        ];
        return $names[array_rand($names)];
    }

    private function getRandomAddress()
    {
        $addresses = [
            '12 Ahmadu Bello Way, Kaduna',
            '45 Independence Avenue, Lagos',
            '78 Zaria Road, Kano',
            '23 University Road, Ibadan',
            '56 Market Street, Abuja',
            '89 Station Road, Port Harcourt',
            '34 School Lane, Enugu',
            '67 Hospital Road, Jos'
        ];
        return $addresses[array_rand($addresses)];
    }
}
