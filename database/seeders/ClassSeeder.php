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
            ['class_name' => 'Nursery', 'level' => 0, 'capacity' => 30],
            ['class_name' => 'Primary 1', 'level' => 1, 'capacity' => 40],
            ['class_name' => 'Primary 2', 'level' => 2, 'capacity' => 40],
            ['class_name' => 'Primary 3', 'level' => 3, 'capacity' => 40],
            ['class_name' => 'Primary 4', 'level' => 4, 'capacity' => 40],
            ['class_name' => 'Primary 5', 'level' => 5, 'capacity' => 40],
            ['class_name' => 'Primary 6', 'level' => 6, 'capacity' => 40],
            ['class_name' => 'Primary 7', 'level' => 7, 'capacity' => 40],
            ['class_name' => 'Senior 1', 'level' => 8, 'capacity' => 35],
            ['class_name' => 'Senior 2', 'level' => 9, 'capacity' => 35],
            ['class_name' => 'Senior 3', 'level' => 10, 'capacity' => 35],
            ['class_name' => 'Senior 4', 'level' => 11, 'capacity' => 35],
            ['class_name' => 'Senior 5', 'level' => 12, 'capacity' => 30],
            ['class_name' => 'Senior 6', 'level' => 13, 'capacity' => 30],
        ];

        foreach ($classes as $class) {
            ClassModel::create($class);
        }

        $this->command->info('✓ Classes seeded successfully!');
    }
}
