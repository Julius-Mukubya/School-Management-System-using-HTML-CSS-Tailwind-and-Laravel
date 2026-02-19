<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $classes = [
            ['class_name' => 'S1', 'level' => 1, 'capacity' => 40],
            ['class_name' => 'S2', 'level' => 2, 'capacity' => 40],
            ['class_name' => 'S3', 'level' => 3, 'capacity' => 40],
            ['class_name' => 'S4', 'level' => 4, 'capacity' => 40],
            ['class_name' => 'S5', 'level' => 5, 'capacity' => 35],
            ['class_name' => 'S6', 'level' => 6, 'capacity' => 35],
        ];

        foreach ($classes as $class) {
            ClassModel::create($class);
        }

        $this->command->info('✓ Classes seeded successfully!');
    }
}
