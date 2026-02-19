<?php

namespace Database\Seeders;

use App\Models\ParentGuardian;
use App\Models\Student;
use Illuminate\Database\Seeder;

class ParentGuardianSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding parent/guardians...');

        $students = Student::all();
        $count = 0;

        foreach ($students as $student) {
            // Each student gets 1-2 parents
            $parentsCount = rand(1, 2);
            
            for ($i = 0; $i < $parentsCount; $i++) {
                $parentName = $this->getRandomParentName();
                ParentGuardian::create([
                    'student_id' => $student->id,
                    'first_name' => $parentName['first_name'],
                    'last_name' => $student->last_name,
                    'relationship' => $i === 0 ? 'Father' : 'Mother',
                    'phone' => '+234' . rand(7000000000, 9999999999),
                    'email' => strtolower($parentName['first_name'] . '.' . $student->last_name) . '@parent.com',
                    'address' => $student->address,
                ]);
                $count++;
            }
        }

        $this->command->info("✓ Created {$count} parent/guardian records");
    }

    private function getRandomParentName()
    {
        $titles = ['Mr.', 'Mrs.', 'Dr.', 'Engr.', 'Chief', 'Alhaji', 'Hajiya'];
        $names = [
            'Abubakar', 'Maryam', 'Chinedu', 'Ngozi', 'Oluwaseun', 'Folake', 
            'Ibrahim', 'Khadija', 'Emmanuel', 'Grace', 'Yusuf', 'Amina'
        ];
        
        return [
            'first_name' => $names[array_rand($names)],
            'title' => $titles[array_rand($titles)]
        ];
    }

    private function getRandomOccupation()
    {
        $occupations = [
            'Civil Servant', 'Business Owner', 'Teacher', 'Engineer', 'Doctor',
            'Lawyer', 'Accountant', 'Trader', 'Farmer', 'Banker', 'Nurse', 'Architect'
        ];
        return $occupations[array_rand($occupations)];
    }
}
