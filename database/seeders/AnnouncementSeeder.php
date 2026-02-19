<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding announcements...');

        $admin = User::whereHas('roles', function($q) {
            $q->where('role_id', 1);
        })->first();

        $announcements = [
            [
                'title' => 'Mid-Term Break Notice',
                'content' => 'The school will be closed for mid-term break from March 15-22. Classes resume on March 23.',
                'target_audience' => 'all',
                'date' => now()->addDays(5),
            ],
            [
                'title' => 'Parent-Teacher Meeting',
                'content' => 'All parents are invited to attend the PTA meeting on Saturday, March 10 at 10:00 AM.',
                'target_audience' => 'parents',
                'date' => now()->addDays(10),
            ],
            [
                'title' => 'Exam Timetable Released',
                'content' => 'The first term examination timetable has been released. Check the notice board for details.',
                'target_audience' => 'students',
                'date' => now()->addDays(15),
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create([
                'title' => $announcement['title'],
                'content' => $announcement['content'],
                'posted_by' => $admin->id,
                'target_audience' => $announcement['target_audience'],
                'date' => $announcement['date'],
                'is_active' => true,
            ]);
        }

        $this->command->info('✓ Created ' . count($announcements) . ' announcements');
    }
}
