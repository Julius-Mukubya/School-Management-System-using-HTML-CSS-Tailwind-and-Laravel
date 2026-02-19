<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Term;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding assessments...');

        $classes = ClassModel::all();
        $subjects = Subject::all();
        $term = Term::first();
        $count = 0;

        $assessmentTypes = [
            ['type' => 'First CA', 'max_marks' => 10, 'days_ago' => 45],
            ['type' => 'Second CA', 'max_marks' => 10, 'days_ago' => 30],
            ['type' => 'Mid-Term Test', 'max_marks' => 20, 'days_ago' => 15],
            ['type' => 'Final Exam', 'max_marks' => 60, 'days_ago' => 5],
        ];

        foreach ($classes as $class) {
            foreach ($subjects as $subject) {
                foreach ($assessmentTypes as $assessment) {
                    Assessment::create([
                        'class_id' => $class->id,
                        'subject_id' => $subject->id,
                        'term_id' => $term->id,
                        'assessment_name' => $assessment['type'] . ' - ' . $subject->subject_name,
                        'assessment_type' => $assessment['type'],
                        'max_marks' => $assessment['max_marks'],
                        'date' => now()->subDays($assessment['days_ago']),
                        'description' => $assessment['type'] . ' for ' . $subject->subject_name,
                    ]);
                    $count++;
                }
            }
        }

        $this->command->info("✓ Created {$count} assessments");
    }
}
