<?php

namespace Database\Seeders;

use App\Models\StudentFee;
use App\Models\Student;
use App\Models\FeeStructure;
use Illuminate\Database\Seeder;

class StudentFeeSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding student fees...');

        $students = Student::all();
        $count = 0;

        foreach ($students as $student) {
            // Get fee structures for student's class (only first term)
            $feeStructures = FeeStructure::where('class_id', $student->class_id)
                ->where('term_id', 1)
                ->get();

            foreach ($feeStructures as $feeStructure) {
                $amountPaid = rand(0, 1) ? $feeStructure->amount : rand(0, $feeStructure->amount);
                
                StudentFee::create([
                    'student_id' => $student->id,
                    'fee_structure_id' => $feeStructure->id,
                    'amount' => $feeStructure->amount,
                    'amount_paid' => $amountPaid,
                    'balance' => $feeStructure->amount - $amountPaid,
                    'status' => $amountPaid >= $feeStructure->amount ? 'paid' : ($amountPaid > 0 ? 'partial' : 'pending'),
                ]);
                $count++;
            }
        }

        $this->command->info("✓ Created {$count} student fee records");
    }
}
