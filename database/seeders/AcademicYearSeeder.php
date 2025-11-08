<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $currentYear = Carbon::now()->year;
        
        $academicYears = [
            [
                'year_name' => ($currentYear - 1) . '/' . $currentYear,
                'start_date' => Carbon::create($currentYear - 1, 9, 1),
                'end_date' => Carbon::create($currentYear, 8, 31),
                'is_current' => false
            ],
            [
                'year_name' => $currentYear . '/' . ($currentYear + 1),
                'start_date' => Carbon::create($currentYear, 9, 1),
                'end_date' => Carbon::create($currentYear + 1, 8, 31),
                'is_current' => true
            ],
        ];

        foreach ($academicYears as $year) {
            AcademicYear::create($year);
        }

        $this->command->info('✓ Academic years seeded successfully!');
    }
}