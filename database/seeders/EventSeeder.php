<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding events...');

        $admin = User::whereHas('roles', function($q) {
            $q->where('role_id', 1);
        })->first();

        $events = [
            [
                'event_name' => 'Inter-House Sports Competition',
                'description' => 'Annual inter-house sports competition featuring athletics, football, and basketball.',
                'date' => now()->addDays(30),
                'start_time' => '08:00:00',
                'end_time' => '16:00:00',
                'location' => 'School Sports Complex',
                'event_type' => 'sports',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'event_name' => 'Science Exhibition',
                'description' => 'Students will showcase their science projects and experiments.',
                'date' => now()->addDays(45),
                'start_time' => '09:00:00',
                'end_time' => '15:00:00',
                'location' => 'School Hall',
                'event_type' => 'academic',
                'created_by' => $admin ? $admin->id : 1,
            ],
            [
                'event_name' => 'Cultural Day',
                'description' => 'Celebration of Nigerian culture with traditional dances, music, and food.',
                'date' => now()->addDays(60),
                'start_time' => '10:00:00',
                'end_time' => '14:00:00',
                'location' => 'School Grounds',
                'event_type' => 'cultural',
                'created_by' => $admin ? $admin->id : 1,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        $this->command->info('✓ Created ' . count($events) . ' events');
    }
}
