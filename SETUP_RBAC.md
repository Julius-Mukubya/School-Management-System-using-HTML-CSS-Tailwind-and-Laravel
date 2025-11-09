# Quick Setup Guide for Role-Based Access Control

## What Was Implemented

I've implemented a comprehensive role-based access control (RBAC) system for your school management application. Here's what's included:

### 1. **Permission System**
- Created `PermissionServiceProvider` to register all permissions as Laravel Gates
- Updated sidebar to hide menu items based on user permissions
- Added role badges to dashboard and profile

### 2. **Middleware**
- `CheckPermission` - Protects routes based on permissions
- `CheckRole` - Protects routes based on roles

### 3. **Custom Blade Directives**
- `@can('permission')` - Check if user has permission
- `@role('rolename')` - Check if user has specific role
- `@hasanyrole(['role1', 'role2'])` - Check if user has any of the roles

### 4. **Database Seeder**
- `PermissionSeeder` - Creates all permissions and assigns them to roles

### 5. **Helper Command**
- `php artisan user:assign-role {email} {role}` - Assign roles to users

### 6. **Views**
- Updated sidebar with permission checks
- Added role badge to dashboard
- Created permissions view at `/profile/permissions`

## Setup Steps

### Step 1: Run the Permission Seeder
```bash
php artisan db:seed --class=PermissionSeeder
```

This will:
- Create all necessary permissions
- Assign permissions to existing roles (Super Admin, Admin, Teacher, Student, Bursar)

### Step 2: Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

### Step 3: Assign Roles to Users
Use the artisan command to assign roles:

```bash
# Assign Super Admin role (full access to everything)
php artisan user:assign-role admin@school.com "Super Admin"

# Assign Teacher role
php artisan user:assign-role teacher@school.com "Teacher"

# Assign Student role
php artisan user:assign-role student@school.com "Student"
```

### Step 4: Test Permissions
Test that permissions are working:

```bash
# Test Super Admin access
php artisan user:test-permissions admin@school.com

# Test other user access
php artisan user:test-permissions teacher@school.com
```

### Step 5: Test the System
1. Login with different user accounts
2. Notice that menu items appear/disappear based on role
3. Visit `/profile/permissions` to see your permissions
4. Try accessing restricted pages

## Default Permission Assignments

### Super Admin
✅ **BYPASSES ALL PERMISSION CHECKS** - Automatic full access to everything
✅ No need to assign individual permissions
✅ Always has access to all features, including new ones added later

### Admin
✅ Most permissions
❌ Cannot delete roles
❌ Cannot delete users
❌ Cannot edit critical settings

### Teacher
✅ View students, classes
✅ Mark attendance
✅ Create/edit assessments and grades
✅ View library, announcements, events, timetable
❌ No access to fees, users, roles, settings

### Student
✅ View dashboard
✅ View own grades
✅ View library, announcements, events, timetable
❌ Very limited access

### Bursar
✅ View students
✅ Full access to fees and payments
✅ View financial reports
❌ No access to academic features

## How to Use in Your Code

### In Blade Views
```blade
{{-- Hide menu item if user doesn't have permission --}}
@can('students.view')
    <a href="{{ route('students.index') }}">Students</a>
@endcan

{{-- Show content only for specific role --}}
@role('Admin')
    <button>Admin Only</button>
@endrole

{{-- Show for multiple roles --}}
@hasanyrole(['Admin', 'Teacher'])
    <div>Content for Admin or Teacher</div>
@endhasanyrole
```

### In Controllers
```php
// Check permission
if (!auth()->user()->hasPermission('students.edit')) {
    abort(403, 'Unauthorized');
}

// Check role
if (!auth()->user()->hasRole('Admin')) {
    abort(403, 'Admin access required');
}

// Check multiple roles
if (!auth()->user()->hasAnyRole(['Admin', 'Teacher'])) {
    abort(403);
}
```

### In Routes
```php
// Protect with permission
Route::middleware(['auth', 'permission:students.view'])->group(function () {
    Route::get('/students', [StudentController::class, 'index']);
});

// Protect with role
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::resource('users', UserController::class);
});
```

## Testing Different Roles

1. **Create test users for each role:**
```bash
php artisan tinker
```

```php
// Create users
$admin = User::create(['name' => 'Admin User', 'email' => 'admin@test.com', 'password' => bcrypt('password')]);
$teacher = User::create(['name' => 'Teacher User', 'email' => 'teacher@test.com', 'password' => bcrypt('password')]);
$student = User::create(['name' => 'Student User', 'email' => 'student@test.com', 'password' => bcrypt('password')]);
```

2. **Assign roles:**
```bash
php artisan user:assign-role admin@test.com "Admin"
php artisan user:assign-role teacher@test.com "Teacher"
php artisan user:assign-role student@test.com "Student"
```

3. **Login and test:**
- Login as each user
- Notice different menu items
- Try accessing different pages
- Check `/profile/permissions` to see assigned permissions

## Troubleshooting

### Menu items not hiding
1. Clear cache: `php artisan cache:clear`
2. Make sure permissions are seeded
3. Check if user has a role assigned

### Permission denied errors
1. Verify user has the correct role
2. Check if role has the required permission
3. Run seeder again if needed

### Changes not reflecting
1. Clear all caches
2. Logout and login again
3. Check browser cache (Ctrl+Shift+R)

## Next Steps

1. **Add more permissions** as needed for new features
2. **Protect controller methods** with permission checks
3. **Add middleware** to route groups
4. **Create custom roles** for specific needs
5. **Use audit logs** to track permission changes

## Files Created/Modified

### New Files:
- `app/Providers/PermissionServiceProvider.php`
- `app/Http/Middleware/CheckRole.php`
- `database/seeders/PermissionSeeder.php`
- `app/Console/Commands/AssignUserRole.php`
- `resources/views/profile/permissions.blade.php`
- `ROLE_BASED_ACCESS_CONTROL.md`
- `SETUP_RBAC.md`

### Modified Files:
- `config/app.php` - Registered PermissionServiceProvider
- `resources/views/partials/sidebar.blade.php` - Added permission checks
- `resources/views/dashboard.blade.php` - Added role badge
- `routes/web.php` - Added permissions route
- `app/Http/Controllers/ProfileController.php` - Added permissions method

## Support

For detailed documentation, see `ROLE_BASED_ACCESS_CONTROL.md`

For questions or issues, check:
1. User has a role assigned
2. Role has permissions assigned
3. Permissions are seeded in database
4. Cache is cleared
