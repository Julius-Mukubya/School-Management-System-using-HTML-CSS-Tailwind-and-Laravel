<?php

namespace Database\Seeders;

use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;

class TermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $currentAcademicYear = AcademicYear::where('is_current', true)->first();
        
        if (!$currentAcademicYear) {
            $this->command->error('No current academic year found!');
            return;
        }

        $currentYear = Carbon::now()->year;

        $terms = [
            [
                'academic_year_id' => $currentAcademicYear->id,
                'term_name' => 'Term 1',
                'start_date' => Carbon::create($currentYear, 9, 1),
                'end_date' => Carbon::create($currentYear, 12, 15),
            ],
            [
                'academic_year_id' => $currentAcademicYear->id,
                'term_name' => 'Term 2',
                'start_date' => Carbon::create($currentYear + 1, 1, 8),
                'end_date' => Carbon::create($currentYear + 1, 4, 15),
            ],
            [
                'academic_year_id' => $currentAcademicYear->id,
                'term_name' => 'Term 3',
                'start_date' => Carbon::create($currentYear + 1, 5, 1),
                'end_date' => Carbon::create($currentYear + 1, 8, 15),
            ],
        ];

        foreach ($terms as $term) {
            Term::create($term);
        }

        $this->command->info('✓ Terms seeded successfully!');
    }
}
