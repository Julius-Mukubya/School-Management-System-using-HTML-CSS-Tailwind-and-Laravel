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
        $sectionNames = ['A', 'B', 'C'];

        foreach ($classes as $class) {
            foreach ($sectionNames as $sectionName) {
                Section::create([
                    'class_id' => $class->id,
                    'section_name' => $sectionName,
                    'room_number' => 'Room ' . $class->level . $sectionName
                ]);
            }
        }

        $this->command->info('✓ Sections seeded successfully! (42 sections created)');
    }
}
