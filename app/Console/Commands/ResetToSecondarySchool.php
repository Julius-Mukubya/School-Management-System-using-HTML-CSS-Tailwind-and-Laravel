<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\ClassModel;
use App\Models\Section;

class ResetToSecondarySchool extends Command
{
    protected $signature = 'school:reset-secondary';
    protected $description = 'Clear all data except users, roles, permissions, settings and create S1-S6 classes with streams A-D';

    public function handle()
    {
        if (!$this->confirm('This will DELETE all students, teachers, classes, sections, fees, payments, expenses, library, events, announcements, attendance, and grades. Keep only users, roles, permissions, and settings. Continue?')) {
            $this->info('Operation cancelled.');
            return;
        }

        $this->info('Starting database reset...');

        DB::beginTransaction();

        try {
            // Clear all data except users, roles, permissions, settings
            $this->info('Clearing students...');
            DB::table('students')->delete();
            
            $this->info('Clearing teachers...');
            DB::table('teachers')->delete();
            
            $this->info('Clearing sections...');
            DB::table('sections')->delete();
            
            $this->info('Clearing classes...');
            DB::table('classes')->delete();
            
            $this->info('Clearing payments...');
            DB::table('payments')->delete();
            
            $this->info('Clearing student fees...');
            DB::table('student_fees')->delete();
            
            $this->info('Clearing expenses...');
            DB::table('expenses')->delete();
            
            $this->info('Clearing library books...');
            DB::table('book_issues')->delete();
            DB::table('library_books')->delete();
            
            $this->info('Clearing announcements...');
            DB::table('announcements')->delete();
            
            $this->info('Clearing events...');
            DB::table('events')->delete();
            
            $this->info('Clearing attendance...');
            DB::table('attendance')->delete();
            
            $this->info('Clearing grades...');
            DB::table('grades')->delete();
            
            $this->info('Clearing assessments...');
            DB::table('assessments')->delete();
            
            // Clear timetables if table exists
            if (DB::getSchemaBuilder()->hasTable('timetables')) {
                $this->info('Clearing timetables...');
                DB::table('timetables')->delete();
            }
            
            // Clear audit logs if table exists
            if (DB::getSchemaBuilder()->hasTable('audit_logs')) {
                $this->info('Clearing audit logs...');
                DB::table('audit_logs')->delete();
            }

            // Create S1-S6 classes
            $this->info('Creating secondary school classes (S1-S6)...');
            
            $classes = [];
            for ($i = 1; $i <= 6; $i++) {
                $class = ClassModel::create([
                    'class_name' => 'Senior ' . $i,
                    'class_numeric' => $i,
                    'level' => $i,
                    'description' => 'Senior ' . $i . ' - Secondary School',
                ]);
                $classes[] = $class;
                $this->info("  ✓ Created: Senior $i");
            }

            // Create streams A-D for each class
            $this->info('Creating streams A-D for each class...');
            $streams = ['A', 'B', 'C', 'D'];
            
            foreach ($classes as $class) {
                foreach ($streams as $stream) {
                    Section::create([
                        'class_id' => $class->id,
                        'section_name' => $stream,
                        'capacity' => 50,
                    ]);
                }
                $this->info("  ✓ Created streams A-D for {$class->class_name}");
            }

            DB::commit();

            $this->info('');
            $this->info('✅ Database reset complete!');
            $this->info('');
            $this->info('Summary:');
            $this->info('  - Kept: Users, Roles, Permissions, Settings');
            $this->info('  - Created: 6 Classes (S1-S6)');
            $this->info('  - Created: 24 Streams (A-D for each class)');
            $this->info('  - Cleared: All other data');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
