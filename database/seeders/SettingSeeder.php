<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $settings = [
            // School Information
            ['setting_key' => 'school_name', 'setting_value' => 'Uganda Martyrs High School Kiboga', 'setting_type' => 'text', 'description' => 'School Name'],
            ['setting_key' => 'school_address', 'setting_value' => '123 Education Street, Kampala, Uganda', 'setting_type' => 'text', 'description' => 'School Address'],
            ['setting_key' => 'school_phone', 'setting_value' => '+256-700-000000', 'setting_type' => 'text', 'description' => 'School Phone Number'],
            ['setting_key' => 'school_email', 'setting_value' => 'info@abcschool.com', 'setting_type' => 'text', 'description' => 'School Email'],
            ['setting_key' => 'school_website', 'setting_value' => 'www.abcschool.com', 'setting_type' => 'text', 'description' => 'School Website'],
            ['setting_key' => 'school_motto', 'setting_value' => 'Excellence in Education', 'setting_type' => 'text', 'description' => 'School Motto'],
            ['setting_key' => 'school_logo', 'setting_value' => '', 'setting_type' => 'text', 'description' => 'School Logo Path'],
            
            // Academic Settings
            ['setting_key' => 'current_academic_year', 'setting_value' => '2024/2025', 'setting_type' => 'text', 'description' => 'Current Academic Year'],
            ['setting_key' => 'current_term', 'setting_value' => 'Term 1', 'setting_type' => 'text', 'description' => 'Current Term'],
            ['setting_key' => 'grading_system', 'setting_value' => 'letter', 'setting_type' => 'text', 'description' => 'Grading System (letter/percentage)'],
            ['setting_key' => 'pass_mark', 'setting_value' => '50', 'setting_type' => 'number', 'description' => 'Pass Mark Percentage'],
            ['setting_key' => 'academic_session_start', 'setting_value' => '08:00', 'setting_type' => 'text', 'description' => 'School Start Time'],
            ['setting_key' => 'academic_session_end', 'setting_value' => '16:00', 'setting_type' => 'text', 'description' => 'School End Time'],
            
            // Attendance Settings
            ['setting_key' => 'attendance_deadline', 'setting_value' => '10:00', 'setting_type' => 'text', 'description' => 'Attendance Marking Deadline'],
            ['setting_key' => 'late_arrival_time', 'setting_value' => '08:30', 'setting_type' => 'text', 'description' => 'Late Arrival Time'],
            ['setting_key' => 'minimum_attendance_percentage', 'setting_value' => '75', 'setting_type' => 'number', 'description' => 'Minimum Required Attendance %'],
            
            // Fee Settings
            ['setting_key' => 'currency', 'setting_value' => 'UGX', 'setting_type' => 'text', 'description' => 'Currency'],
            ['setting_key' => 'currency_symbol', 'setting_value' => 'UGX', 'setting_type' => 'text', 'description' => 'Currency Symbol'],
            ['setting_key' => 'late_fee_penalty', 'setting_value' => '5', 'setting_type' => 'number', 'description' => 'Late Fee Penalty (%)'],
            ['setting_key' => 'payment_methods', 'setting_value' => json_encode(['cash', 'bank_transfer', 'mobile_money', 'cheque']), 'setting_type' => 'json', 'description' => 'Accepted Payment Methods'],
            ['setting_key' => 'enable_online_payment', 'setting_value' => '0', 'setting_type' => 'boolean', 'description' => 'Enable Online Payment'],
            
            // Library Settings
            ['setting_key' => 'book_issue_days', 'setting_value' => '14', 'setting_type' => 'number', 'description' => 'Book Issue Duration (days)'],
            ['setting_key' => 'overdue_fine_per_day', 'setting_value' => '500', 'setting_type' => 'number', 'description' => 'Overdue Fine Per Day'],
            ['setting_key' => 'max_books_per_student', 'setting_value' => '3', 'setting_type' => 'number', 'description' => 'Maximum Books Per Student'],
            ['setting_key' => 'max_books_per_teacher', 'setting_value' => '5', 'setting_type' => 'number', 'description' => 'Maximum Books Per Teacher'],
            
            // Notification Settings
            ['setting_key' => 'email_notifications', 'setting_value' => '1', 'setting_type' => 'boolean', 'description' => 'Enable Email Notifications'],
            ['setting_key' => 'sms_notifications', 'setting_value' => '0', 'setting_type' => 'boolean', 'description' => 'Enable SMS Notifications'],
            ['setting_key' => 'notification_email', 'setting_value' => 'notifications@abcschool.com', 'setting_type' => 'text', 'description' => 'System Notification Email'],
            
            // System Settings
            ['setting_key' => 'timezone', 'setting_value' => 'Africa/Kampala', 'setting_type' => 'text', 'description' => 'System Timezone'],
            ['setting_key' => 'date_format', 'setting_value' => 'd/m/Y', 'setting_type' => 'text', 'description' => 'Date Format'],
            ['setting_key' => 'time_format', 'setting_value' => 'H:i', 'setting_type' => 'text', 'description' => 'Time Format'],
            ['setting_key' => 'maintenance_mode', 'setting_value' => '0', 'setting_type' => 'boolean', 'description' => 'Maintenance Mode'],
            ['setting_key' => 'app_version', 'setting_value' => '1.0.0', 'setting_type' => 'text', 'description' => 'Application Version'],
            
            // Report Settings
            ['setting_key' => 'report_card_template', 'setting_value' => 'default', 'setting_type' => 'text', 'description' => 'Report Card Template'],
            ['setting_key' => 'show_class_rank', 'setting_value' => '1', 'setting_type' => 'boolean', 'description' => 'Show Class Rank on Report'],
            ['setting_key' => 'show_grade_comment', 'setting_value' => '1', 'setting_type' => 'boolean', 'description' => 'Show Grade Comments'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        $this->command->info('✓ Settings seeded successfully!');
    }
}
