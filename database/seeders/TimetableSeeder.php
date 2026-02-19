<?php

namespace Database\Seeders;

use App\Models\Timetable;
use App\Models\ClassAssignment;
use Illuminate\Database\Seeder;

class TimetableSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding timetables...');

        $classAssignments = ClassAssignment::with(['class', 'section', 'subject', 'teacher'])->get();
        $count = 0;

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $periods = [
            ['start' => '08:00', 'end' => '09:00'],
            ['start' => '09:00', 'end' => '10:00'],
            ['start' => '10:00', 'end' => '11:00'],
            ['start' => '11:30', 'end' => '12:30'],
            ['start' => '12:30', 'end' => '13:30'],
        ];

        // Group assignments by class and section
        $grouped = $classAssignments->groupBy(function($item) {
            return $item->class_id . '-' . $item->section_id;
        });

        foreach ($grouped as $assignments) {
            $assignmentIndex = 0;
            
            foreach ($days as $day) {
                foreach ($periods as $period) {
                    if ($assignmentIndex >= $assignments->count()) {
                        $assignmentIndex = 0; // Reset if we run out
                    }
                    
                    $assignment = $assignments[$assignmentIndex];
                    
                    Timetable::create([
                        'class_id' => $assignment->class_id,
                        'section_id' => $assignment->section_id,
                        'subject_id' => $assignment->subject_id,
                        'teacher_id' => $assignment->teacher_id,
                        'day_of_week' => $day,
                        'start_time' => $period['start'],
                        'end_time' => $period['end'],
                        'room' => 'Room ' . rand(101, 350),
                    ]);
                    
                    $count++;
                    $assignmentIndex++;
                }
            }
        }

        $this->command->info("✓ Created {$count} timetable entries");
    }
}
