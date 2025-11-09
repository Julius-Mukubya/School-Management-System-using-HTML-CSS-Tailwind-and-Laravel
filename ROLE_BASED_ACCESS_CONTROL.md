# Role-Based Access Control (RBAC) Implementation

## Overview
This school management system implements a comprehensive role-based access control system to manage user permissions and restrict access to features based on user roles.

## Setup Instructions

### 1. Run Permission Seeder
After setting up your database, run the permission seeder to populate default permissions:

```bash
php artisan db:seed --class=PermissionSeeder
```

This will create all necessary permissions and assign them to existing roles.

### 2. Clear Cache
After seeding permissions, clear the application cache:

```bash
php artisan cache:clear
php artisan config:clear
```

## Default Roles & Permissions

### Super Admin
- **FULL ACCESS TO EVERYTHING** - Bypasses all permission checks
- Automatically granted access to all features, even new ones
- Can manage all users, roles, and permissions
- Can modify system settings
- No need to assign individual permissions

### Admin
- Access to most features
- Cannot delete roles or users
- Cannot modify critical system settings

### Teacher
- View students and classes
- Mark and view attendance
- Create and manage assessments
- Create and edit grades
- View library, announcements, events, and timetable

### Student
- View own dashboard
- View own grades
- View library, announcements, events, and timetable
- Limited access to personal information

### Bursar
- View students
- Full access to fees and payments
- View financial reports
- Collect fees

## Usage in Code

### In Blade Views

#### Check Permission
```blade
@can('students.view')
    <a href="{{ route('students.index') }}">View Students</a>
@endcan
```

#### Check Role
```blade
@role('Admin')
    <button>Admin Only Button</button>
@endrole
```

#### Check Multiple Roles
```blade
@hasanyrole(['Admin', 'Teacher'])
    <div>Content for Admin or Teacher</div>
@endhasanyrole
```

### In Controllers

#### Using Middleware
```php
// In route definition
Route::get('/students', [StudentController::class, 'index'])
    ->middleware('permission:students.view');

// Check role
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('role:Admin,Super Admin');
```

#### In Controller Methods
```php
public function index()
{
    // Check permission
    if (!auth()->user()->hasPermission('students.view')) {
        abort(403, 'Unauthorized');
    }
    
    // Check role
    if (!auth()->user()->hasRole('Admin')) {
        abort(403, 'Admin access required');
    }
    
    // Check multiple roles
    if (!auth()->user()->hasAnyRole(['Admin', 'Teacher'])) {
        abort(403, 'Unauthorized');
    }
}
```

#### Using Gates
```php
use Illuminate\Support\Facades\Gate;

if (Gate::allows('students.view')) {
    // User has permission
}

if (Gate::denies('students.edit')) {
    abort(403);
}
```

### In Routes

```php
// Protect route with permission
Route::middleware(['auth', 'permission:students.view'])->group(function () {
    Route::get('/students', [StudentController::class, 'index']);
});

// Protect route with role
Route::middleware(['auth', 'role:Admin,Super Admin'])->group(function () {
    Route::resource('users', UserController::class);
});
```

## Available Permissions

### Students Module
- `students.view` - View students list
- `students.create` - Create new students
- `students.edit` - Edit student information
- `students.delete` - Delete students

### Teachers Module
- `teachers.view` - View teachers list
- `teachers.create` - Create new teachers
- `teachers.edit` - Edit teacher information
- `teachers.delete` - Delete teachers

### Classes Module
- `classes.view` - View classes
- `classes.create` - Create classes
- `classes.edit` - Edit classes
- `classes.delete` - Delete classes

### Attendance Module
- `attendance.view` - View attendance records
- `attendance.mark` - Mark attendance
- `attendance.edit` - Edit attendance records

### Assessments Module
- `assessments.view` - View assessments
- `assessments.create` - Create assessments
- `assessments.edit` - Edit assessments
- `assessments.delete` - Delete assessments

### Grades Module
- `grades.view` - View grades
- `grades.create` - Create grades
- `grades.edit` - Edit grades
- `grades.delete` - Delete grades

### Fees Module
- `fees.view` - View fees
- `fees.create` - Create fee structures
- `fees.edit` - Edit fee structures
- `fees.delete` - Delete fee structures
- `fees.collect` - Collect fee payments

### Library Module
- `library.view` - View library
- `library.create` - Add books
- `library.edit` - Edit books
- `library.delete` - Delete books
- `library.issue` - Issue books to students

### Announcements Module
- `announcements.view` - View announcements
- `announcements.create` - Create announcements
- `announcements.edit` - Edit announcements
- `announcements.delete` - Delete announcements

### Events Module
- `events.view` - View events
- `events.create` - Create events
- `events.edit` - Edit events
- `events.delete` - Delete events

### Timetable Module
- `timetable.view` - View timetable
- `timetable.create` - Create timetable
- `timetable.edit` - Edit timetable
- `timetable.delete` - Delete timetable

### Reports Module
- `reports.view` - View reports
- `reports.academic` - View academic reports
- `reports.financial` - View financial reports
- `reports.attendance` - View attendance reports

### Users Module
- `users.view` - View users
- `users.create` - Create users
- `users.edit` - Edit users
- `users.delete` - Delete users

### Roles Module
- `roles.view` - View roles
- `roles.create` - Create roles
- `roles.edit` - Edit roles
- `roles.delete` - Delete roles

### Settings Module
- `settings.view` - View settings
- `settings.edit` - Edit settings

### Audit Module
- `audit.view` - View audit logs

## Adding New Permissions

1. Add the permission to the database:
```php
Permission::create([
    'permission_name' => 'new.permission',
    'description' => 'Description of permission'
]);
```

2. Assign to roles:
```php
$role = Role::where('role_name', 'Admin')->first();
$permission = Permission::where('permission_name', 'new.permission')->first();
$role->permissions()->attach($permission->id);
```

3. Use in views or controllers as shown above.

## Testing Permissions

Test a user's permissions with this command:
```bash
php artisan user:test-permissions user@email.com
```

This will show:
- User's roles
- Whether they're a Super Admin
- Which permissions they have access to
- Total permission count

## Troubleshooting

### Super Admin can't access something
1. Verify user has "Super Admin" role (exact name match)
2. Clear cache: `php artisan cache:clear`
3. Test with: `php artisan user:test-permissions admin@email.com`

### Permission not working
1. Clear cache: `php artisan cache:clear`
2. Verify permission exists in database
3. Check if user's role has the permission assigned
4. Test with the test command above

### User can't access anything
1. Verify user has a role assigned
2. Check if role has permissions
3. Run the permission seeder again
4. Assign Super Admin role for full access

### Changes not reflecting
1. Clear all caches
2. Restart the development server
3. Check browser cache
4. Logout and login again

## Security Best Practices

1. Always check permissions in both views AND controllers
2. Use middleware for route protection
3. Never trust client-side permission checks alone
4. Regularly audit user permissions
5. Use the audit log to track permission changes
6. Implement the principle of least privilege
