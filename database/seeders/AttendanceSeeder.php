<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding attendance records...');

        $students = Student::all();
        $teachers = User::whereHas('roles', function($q) {
            $q->where('role_id', 3); // Teacher role
        })->get();
        
        $count = 0;
        $daysBack = 20; // Last 20 days

        foreach ($students as $student) {
            for ($i = 0; $i < $daysBack; $i++) {
                $date = now()->subDays($i);
                
                // Skip weekends
                if ($date->isWeekend()) {
                    continue;
                }

                $status = $this->getRandomStatus();
                
                Attendance::create([
                    'student_id' => $student->id,
                    'date' => $date,
                    'class_id' => $student->class_id,
                    'status' => $status,
                    'marked_by' => $teachers->random()->id,
                    'remarks' => $status === 'absent' ? 'No reason provided' : null,
                ]);
                $count++;
            }
        }

        $this->command->info("✓ Created {$count} attendance records");
    }

    private function getRandomStatus()
    {
        $rand = rand(1, 100);
        if ($rand <= 85) return 'present';
        if ($rand <= 95) return 'absent';
        return 'late';
    }
}
