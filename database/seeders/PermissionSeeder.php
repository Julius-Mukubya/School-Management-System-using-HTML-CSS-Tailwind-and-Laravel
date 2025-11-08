<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $permissions = [
            // User Management
            ['permission_name' => 'users.view', 'description' => 'View users'],
            ['permission_name' => 'users.create', 'description' => 'Create users'],
            ['permission_name' => 'users.edit', 'description' => 'Edit users'],
            ['permission_name' => 'users.delete', 'description' => 'Delete users'],
            
            // Student Management
            ['permission_name' => 'students.view', 'description' => 'View students'],
            ['permission_name' => 'students.create', 'description' => 'Create students'],
            ['permission_name' => 'students.edit', 'description' => 'Edit students'],
            ['permission_name' => 'students.delete', 'description' => 'Delete students'],
            
            // Teacher Management
            ['permission_name' => 'teachers.view', 'description' => 'View teachers'],
            ['permission_name' => 'teachers.create', 'description' => 'Create teachers'],
            ['permission_name' => 'teachers.edit', 'description' => 'Edit teachers'],
            ['permission_name' => 'teachers.delete', 'description' => 'Delete teachers'],
            
            // Attendance
            ['permission_name' => 'attendance.view', 'description' => 'View attendance'],
            ['permission_name' => 'attendance.mark', 'description' => 'Mark attendance'],
            ['permission_name' => 'attendance.edit', 'description' => 'Edit attendance'],
            ['permission_name' => 'attendance.reports', 'description' => 'View attendance reports'],
            
            // Grades & Assessments
            ['permission_name' => 'assessments.view', 'description' => 'View assessments'],
            ['permission_name' => 'assessments.create', 'description' => 'Create assessments'],
            ['permission_name' => 'assessments.edit', 'description' => 'Edit assessments'],
            ['permission_name' => 'assessments.delete', 'description' => 'Delete assessments'],
            ['permission_name' => 'grades.view', 'description' => 'View grades'],
            ['permission_name' => 'grades.enter', 'description' => 'Enter grades'],
            ['permission_name' => 'grades.edit', 'description' => 'Edit grades'],
            
            // Fees & Payments
            ['permission_name' => 'fees.view', 'description' => 'View fees'],
            ['permission_name' => 'fees.create', 'description' => 'Create fee structures'],
            ['permission_name' => 'fees.edit', 'description' => 'Edit fees'],
            ['permission_name' => 'payments.view', 'description' => 'View payments'],
            ['permission_name' => 'payments.record', 'description' => 'Record payments'],
            ['permission_name' => 'payments.reports', 'description' => 'View payment reports'],
            
            // Expenses
            ['permission_name' => 'expenses.view', 'description' => 'View expenses'],
            ['permission_name' => 'expenses.create', 'description' => 'Create expenses'],
            ['permission_name' => 'expenses.approve', 'description' => 'Approve expenses'],
            ['permission_name' => 'expenses.reports', 'description' => 'View expense reports'],
            
            // Library
            ['permission_name' => 'library.view', 'description' => 'View library books'],
            ['permission_name' => 'library.manage', 'description' => 'Manage library inventory'],
            ['permission_name' => 'library.issue', 'description' => 'Issue books'],
            ['permission_name' => 'library.return', 'description' => 'Return books'],
            
            // Announcements
            ['permission_name' => 'announcements.view', 'description' => 'View announcements'],
            ['permission_name' => 'announcements.create', 'description' => 'Create announcements'],
            ['permission_name' => 'announcements.edit', 'description' => 'Edit announcements'],
            ['permission_name' => 'announcements.delete', 'description' => 'Delete announcements'],
            
            // Events
            ['permission_name' => 'events.view', 'description' => 'View events'],
            ['permission_name' => 'events.create', 'description' => 'Create events'],
            ['permission_name' => 'events.edit', 'description' => 'Edit events'],
            ['permission_name' => 'events.delete', 'description' => 'Delete events'],
            
            // Reports
            ['permission_name' => 'reports.academic', 'description' => 'View academic reports'],
            ['permission_name' => 'reports.financial', 'description' => 'View financial reports'],
            ['permission_name' => 'reports.attendance', 'description' => 'View attendance reports'],
            
            // Settings
            ['permission_name' => 'settings.view', 'description' => 'View settings'],
            ['permission_name' => 'settings.edit', 'description' => 'Edit settings'],
            
            // Audit Logs
            ['permission_name' => 'audit.view', 'description' => 'View audit logs'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Assign all permissions to Super Admin
        $superAdmin = Role::where('role_name', 'Super Admin')->first();
        if ($superAdmin) {
            $allPermissions = Permission::all();
            $superAdmin->permissions()->attach($allPermissions);
        }

        $this->command->info('✓ Permissions seeded and assigned to Super Admin successfully!');
    }
}
