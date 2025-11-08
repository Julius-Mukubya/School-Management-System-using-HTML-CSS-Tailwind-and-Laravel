<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $subjects = [
            ['subject_name' => 'Mathematics', 'subject_code' => 'MATH', 'description' => 'Mathematics'],
            ['subject_name' => 'English', 'subject_code' => 'ENG', 'description' => 'English Language'],
            ['subject_name' => 'Science', 'subject_code' => 'SCI', 'description' => 'General Science'],
            ['subject_name' => 'Social Studies', 'subject_code' => 'SST', 'description' => 'Social Studies'],
            ['subject_name' => 'Religious Education', 'subject_code' => 'CRE', 'description' => 'Christian Religious Education'],
            ['subject_name' => 'Physical Education', 'subject_code' => 'PE', 'description' => 'Physical Education'],
            ['subject_name' => 'Art & Design', 'subject_code' => 'ART', 'description' => 'Art and Design'],
            ['subject_name' => 'Music', 'subject_code' => 'MUS', 'description' => 'Music'],
            ['subject_name' => 'Computer Studies', 'subject_code' => 'ICT', 'description' => 'Information Technology'],
            ['subject_name' => 'Biology', 'subject_code' => 'BIO', 'description' => 'Biology'],
            ['subject_name' => 'Chemistry', 'subject_code' => 'CHEM', 'description' => 'Chemistry'],
            ['subject_name' => 'Physics', 'subject_code' => 'PHY', 'description' => 'Physics'],
            ['subject_name' => 'History', 'subject_code' => 'HIST', 'description' => 'History'],
            ['subject_name' => 'Geography', 'subject_code' => 'GEO', 'description' => 'Geography'],
            ['subject_name' => 'Literature', 'subject_code' => 'LIT', 'description' => 'Literature in English'],
            ['subject_name' => 'Agriculture', 'subject_code' => 'AGR', 'description' => 'Agriculture'],
            ['subject_name' => 'Commerce', 'subject_code' => 'COM', 'description' => 'Commerce'],
            ['subject_name' => 'Entrepreneurship', 'subject_code' => 'ENT', 'description' => 'Entrepreneurship Education'],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }

        $this->command->info('✓ Subjects seeded successfully!');
    }
}
