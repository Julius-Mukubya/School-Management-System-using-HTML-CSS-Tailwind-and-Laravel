<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\ClassModel;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $classes = ClassModel::all();
        $totalSections = 0;

        foreach ($classes as $class) {
            // S1 to S4: Streams A, B, C, D
            if (in_array($class->class_name, ['S1', 'S2', 'S3', 'S4'])) {
                $sectionNames = ['A', 'B', 'C', 'D'];
            }
            // S5 to S6: Streams A1, A2, Sci1, Sci2
            elseif (in_array($class->class_name, ['S5', 'S6'])) {
                $sectionNames = ['A1', 'A2', 'Sci1', 'Sci2'];
            }
            else {
                // Default for any other classes
                $sectionNames = ['A', 'B'];
            }

            foreach ($sectionNames as $sectionName) {
                Section::create([
                    'class_id' => $class->id,
                    'section_name' => $sectionName,
                    'room_number' => 'Room ' . $class->class_name . '-' . $sectionName
                ]);
                $totalSections++;
            }
        }

        $this->command->info("✓ Sections seeded successfully! ({$totalSections} sections created)");
    }
}
