<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define all permissions
        $permissions = [
            // Dashboard
            ['permission_name' => 'dashboard.view', 'description' => 'View dashboard'],
            
            // Students
            ['permission_name' => 'students.view', 'description' => 'View students'],
            ['permission_name' => 'students.create', 'description' => 'Create students'],
            ['permission_name' => 'students.edit', 'description' => 'Edit students'],
            ['permission_name' => 'students.delete', 'description' => 'Delete students'],
            
            // Teachers
            ['permission_name' => 'teachers.view', 'description' => 'View teachers'],
            ['permission_name' => 'teachers.create', 'description' => 'Create teachers'],
            ['permission_name' => 'teachers.edit', 'description' => 'Edit teachers'],
            ['permission_name' => 'teachers.delete', 'description' => 'Delete teachers'],
            
            // Classes
            ['permission_name' => 'classes.view', 'description' => 'View classes'],
            ['permission_name' => 'classes.create', 'description' => 'Create classes'],
            ['permission_name' => 'classes.edit', 'description' => 'Edit classes'],
            ['permission_name' => 'classes.delete', 'description' => 'Delete classes'],
            
            // Attendance
            ['permission_name' => 'attendance.view', 'description' => 'View attendance'],
            ['permission_name' => 'attendance.mark', 'description' => 'Mark attendance'],
            ['permission_name' => 'attendance.edit', 'description' => 'Edit attendance'],
            
            // Assessments
            ['permission_name' => 'assessments.view', 'description' => 'View assessments'],
            ['permission_name' => 'assessments.create', 'description' => 'Create assessments'],
            ['permission_name' => 'assessments.edit', 'description' => 'Edit assessments'],
            ['permission_name' => 'assessments.delete', 'description' => 'Delete assessments'],
            
            // Grades
            ['permission_name' => 'grades.view', 'description' => 'View grades'],
            ['permission_name' => 'grades.create', 'description' => 'Create grades'],
            ['permission_name' => 'grades.edit', 'description' => 'Edit grades'],
            ['permission_name' => 'grades.delete', 'description' => 'Delete grades'],
            
            // Fees
            ['permission_name' => 'fees.view', 'description' => 'View fees'],
            ['permission_name' => 'fees.create', 'description' => 'Create fees'],
            ['permission_name' => 'fees.edit', 'description' => 'Edit fees'],
            ['permission_name' => 'fees.delete', 'description' => 'Delete fees'],
            ['permission_name' => 'fees.collect', 'description' => 'Collect fees'],
            
            // Expenses
            ['permission_name' => 'expenses.view', 'description' => 'View expenses'],
            ['permission_name' => 'expenses.create', 'description' => 'Create expenses'],
            ['permission_name' => 'expenses.edit', 'description' => 'Edit expenses'],
            ['permission_name' => 'expenses.delete', 'description' => 'Delete expenses'],
            ['permission_name' => 'expenses.approve', 'description' => 'Approve expenses'],
            
            // Library
            ['permission_name' => 'library.view', 'description' => 'View library'],
            ['permission_name' => 'library.create', 'description' => 'Add books'],
            ['permission_name' => 'library.edit', 'description' => 'Edit books'],
            ['permission_name' => 'library.delete', 'description' => 'Delete books'],
            ['permission_name' => 'library.issue', 'description' => 'Issue books'],
            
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
            
            // Timetable
            ['permission_name' => 'timetable.view', 'description' => 'View timetable'],
            ['permission_name' => 'timetable.create', 'description' => 'Create timetable'],
            ['permission_name' => 'timetable.edit', 'description' => 'Edit timetable'],
            ['permission_name' => 'timetable.delete', 'description' => 'Delete timetable'],
            
            // Reports
            ['permission_name' => 'reports.view', 'description' => 'View reports'],
            ['permission_name' => 'reports.academic', 'description' => 'View academic reports'],
            ['permission_name' => 'reports.financial', 'description' => 'View financial reports'],
            ['permission_name' => 'reports.attendance', 'description' => 'View attendance reports'],
            
            // Users
            ['permission_name' => 'users.view', 'description' => 'View users'],
            ['permission_name' => 'users.create', 'description' => 'Create users'],
            ['permission_name' => 'users.edit', 'description' => 'Edit users'],
            ['permission_name' => 'users.delete', 'description' => 'Delete users'],
            
            // Roles
            ['permission_name' => 'roles.view', 'description' => 'View roles'],
            ['permission_name' => 'roles.create', 'description' => 'Create roles'],
            ['permission_name' => 'roles.edit', 'description' => 'Edit roles'],
            ['permission_name' => 'roles.delete', 'description' => 'Delete roles'],
            
            // Settings
            ['permission_name' => 'settings.view', 'description' => 'View settings'],
            ['permission_name' => 'settings.edit', 'description' => 'Edit settings'],
            
            // Audit Logs
            ['permission_name' => 'audit.view', 'description' => 'View audit logs'],
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['permission_name' => $permission['permission_name']],
                ['description' => $permission['description']]
            );
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    private function assignPermissionsToRoles()
    {
        // Super Admin - All permissions
        $superAdmin = Role::where('role_name', 'Super Admin')->first();
        if ($superAdmin) {
            $allPermissions = Permission::all();
            $superAdmin->permissions()->sync($allPermissions->pluck('id'));
        }

        // Admin - Most permissions except super admin functions
        $admin = Role::where('role_name', 'Admin')->first();
        if ($admin) {
            $adminPermissions = Permission::whereNotIn('permission_name', [
                'roles.delete',
                'users.delete',
                'settings.edit'
            ])->get();
            $admin->permissions()->sync($adminPermissions->pluck('id'));
        }

        // Teacher - Limited permissions
        $teacher = Role::where('role_name', 'Teacher')->first();
        if ($teacher) {
            $teacherPermissions = Permission::whereIn('permission_name', [
                'dashboard.view',
                'students.view',
                'classes.view',
                'attendance.view',
                'attendance.mark',
                'assessments.view',
                'assessments.create',
                'assessments.edit',
                'grades.view',
                'grades.create',
                'grades.edit',
                'library.view',
                'announcements.view',
                'events.view',
                'timetable.view',
            ])->get();
            $teacher->permissions()->sync($teacherPermissions->pluck('id'));
        }

        // Student - Very limited permissions
        $student = Role::where('role_name', 'Student')->first();
        if ($student) {
            $studentPermissions = Permission::whereIn('permission_name', [
                'dashboard.view',
                'grades.view',
                'library.view',
                'announcements.view',
                'events.view',
                'timetable.view',
            ])->get();
            $student->permissions()->sync($studentPermissions->pluck('id'));
        }

        // Bursar - Financial permissions
        $bursar = Role::where('role_name', 'Bursar')->first();
        if ($bursar) {
            $bursarPermissions = Permission::whereIn('permission_name', [
                'dashboard.view',
                'students.view',
                'fees.view',
                'fees.create',
                'fees.edit',
                'fees.collect',
                'expenses.view',
                'expenses.create',
                'expenses.edit',
                'reports.view',
                'reports.financial',
            ])->get();
            $bursar->permissions()->sync($bursarPermissions->pluck('id'));
        }
    }
}
