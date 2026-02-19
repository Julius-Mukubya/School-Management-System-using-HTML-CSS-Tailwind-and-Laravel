<?php

namespace Database\Seeders;

use App\Models\FeeStructure;
use App\Models\ClassModel;
use App\Models\AcademicYear;
use App\Models\Term;
use Illuminate\Database\Seeder;

class FeeStructureSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding fee structures...');

        $classes = ClassModel::all();
        $academicYear = AcademicYear::first();
        $term = Term::first(); // Only first term
        $count = 0;

        $feeTypes = [
            'Tuition Fee' => [
                'S1' => 50000, 'S2' => 50000, 'S3' => 50000,
                'S4' => 60000, 'S5' => 60000, 'S6' => 60000,
            ],
            'Development Levy' => 15000,
            'Sports Fee' => 5000,
        ];

        foreach ($classes as $class) {
            foreach ($feeTypes as $feeType => $amount) {
                if (is_array($amount)) {
                    $amount = $amount[$class->class_name] ?? 50000;
                }

                FeeStructure::create([
                    'class_id' => $class->id,
                    'academic_year_id' => $academicYear->id,
                    'term_id' => $term->id,
                    'fee_type' => $feeType,
                    'amount' => $amount,
                    'due_date' => $term->start_date->addDays(30),
                ]);
                $count++;
            }
        }

        $this->command->info("✓ Created {$count} fee structures");
    }
}
