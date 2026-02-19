<?php

namespace Database\Seeders;

use App\Models\ClassAssignment;
use App\Models\ClassModel;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class ClassAssignmentSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding class assignments...');

        $teachers = Teacher::all();
        $classes = ClassModel::with('sections')->get();
        $subjects = Subject::all();
        $count = 0;

        foreach ($classes as $class) {
            foreach ($class->sections as $section) {
                // Assign 5-7 subjects per section
                $assignedSubjects = $subjects->random(rand(5, 7));
                
                foreach ($assignedSubjects as $subject) {
                    // Assign a random teacher
                    $teacher = $teachers->random();
                    
                    ClassAssignment::create([
                        'class_id' => $class->id,
                        'section_id' => $section->id,
                        'subject_id' => $subject->id,
                        'teacher_id' => $teacher->id,
                        'academic_year_id' => 1, // Current academic year
                        'term_id' => 1, // Current term
                    ]);
                    $count++;
                }
            }
        }

        $this->command->info("✓ Created {$count} class assignments");
    }
}
