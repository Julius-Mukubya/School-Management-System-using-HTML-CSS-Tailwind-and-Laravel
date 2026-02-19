<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Assessment;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding grades...');

        $students = Student::all();
        $this->command->info("Found {$students->count()} students");

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Please run StudentSeeder first.');
            return;
        }

        $count = 0;

        foreach ($students as $student) {
            // Get assessments for student's class (removed date filter)
            $assessments = Assessment::where('class_id', $student->class_id)->get();
            
            if ($assessments->isEmpty()) {
                $this->command->warn("No assessments found for class_id: {$student->class_id}");
                continue;
            }

            foreach ($assessments as $assessment) {
                $marksObtained = rand(40, $assessment->max_marks);
                $percentage = ($marksObtained / $assessment->max_marks) * 100;
                
                Grade::create([
                    'student_id' => $student->id,
                    'assessment_id' => $assessment->id,
                    'marks_obtained' => $marksObtained,
                    'grade' => $this->calculateGrade($percentage),
                    'remarks' => $this->getRemarks($percentage),
                ]);
                $count++;
            }
        }

        $this->command->info("✓ Created {$count} grade records");
    }

    private function calculateGrade($percentage)
    {
        if ($percentage >= 75) return 'A';
        if ($percentage >= 65) return 'B';
        if ($percentage >= 55) return 'C';
        if ($percentage >= 45) return 'D';
        if ($percentage >= 40) return 'E';
        return 'F';
    }

    private function getRemarks($percentage)
    {
        if ($percentage >= 75) return 'Excellent';
        if ($percentage >= 65) return 'Very Good';
        if ($percentage >= 55) return 'Good';
        if ($percentage >= 45) return 'Fair';
        if ($percentage >= 40) return 'Pass';
        return 'Fail';
    }
}
