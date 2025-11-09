# RBAC Quick Reference Card

## Common Commands

```bash
# Seed permissions
php artisan db:seed --class=PermissionSeeder

# Assign role to user
php artisan user:assign-role user@email.com "Super Admin"
php artisan user:assign-role user@email.com "Admin"
php artisan user:assign-role user@email.com "Teacher"

# Test user permissions
php artisan user:test-permissions user@email.com

# Clear cache
php artisan cache:clear
php artisan config:clear
```

## Role Hierarchy

| Role | Access Level | Description |
|------|-------------|-------------|
| **Super Admin** | 🟢 FULL ACCESS | Bypasses all checks, sees everything |
| **Admin** | 🟡 HIGH ACCESS | Most features, limited deletions |
| **Teacher** | 🟠 MEDIUM ACCESS | Academic features only |
| **Bursar** | 🟠 MEDIUM ACCESS | Financial features only |
| **Student** | 🔴 LIMITED ACCESS | View-only, personal data |

## Quick Checks in Code

### In Blade Views
```blade
{{-- Check permission --}}
@can('students.view')
    <a href="{{ route('students.index') }}">Students</a>
@endcan

{{-- Check role --}}
@role('Admin')
    <button>Admin Only</button>
@endrole

{{-- Check if Super Admin --}}
@if(auth()->user()->isSuperAdmin())
    <div>Super Admin Content</div>
@endif
```

### In Controllers
```php
// Check permission
if (!auth()->user()->hasPermission('students.edit')) {
    abort(403);
}

// Check if Super Admin
if (auth()->user()->isSuperAdmin()) {
    // Allow everything
}

// Check if Admin or Super Admin
if (auth()->user()->isAdmin()) {
    // Admin level access
}
```

### In Routes
```php
// Protect with permission
Route::middleware(['auth', 'permission:students.view'])->group(function () {
    Route::get('/students', [StudentController::class, 'index']);
});

// Protect with role
Route::middleware(['auth', 'role:Admin,Super Admin'])->group(function () {
    Route::resource('users', UserController::class);
});
```

## Permission Naming Convention

Format: `{module}.{action}`

Examples:
- `students.view` - View students list
- `students.create` - Create new student
- `students.edit` - Edit student
- `students.delete` - Delete student

## Available Modules

- students
- teachers
- classes
- attendance
- assessments
- grades
- fees
- library
- announcements
- events
- timetable
- reports
- users
- roles
- settings
- audit

## Common Actions

- `view` - View/list items
- `create` - Create new items
- `edit` - Edit existing items
- `delete` - Delete items
- `mark` - Mark attendance
- `collect` - Collect fees
- `issue` - Issue library books

## Troubleshooting Quick Fixes

| Problem | Solution |
|---------|----------|
| Super Admin can't access | Check role name is exactly "Super Admin" |
| Permission not working | `php artisan cache:clear` |
| Menu items not showing | Run permission seeder |
| 403 errors | Check user has role assigned |
| Changes not reflecting | Clear cache + logout/login |

## Testing Checklist

- [ ] Run permission seeder
- [ ] Assign Super Admin role to test user
- [ ] Test Super Admin can see all menu items
- [ ] Test Super Admin can access all pages
- [ ] Test other roles have limited access
- [ ] Check `/profile/permissions` page works
- [ ] Verify role badges show on dashboard

## Important Notes

⚠️ **Super Admin bypasses ALL checks** - No need to assign individual permissions

⚠️ **Role names are case-sensitive** - Must be exact match

⚠️ **Always clear cache** after permission changes

⚠️ **Test with multiple roles** to verify restrictions work

## Quick Setup (New Installation)

```bash
# 1. Seed permissions
php artisan db:seed --class=PermissionSeeder

# 2. Create Super Admin user
php artisan tinker
>>> $user = User::create(['name' => 'Admin', 'email' => 'admin@school.com', 'password' => bcrypt('password')]);
>>> exit

# 3. Assign Super Admin role
php artisan user:assign-role admin@school.com "Super Admin"

# 4. Test
php artisan user:test-permissions admin@school.com

# 5. Clear cache
php artisan cache:clear

# 6. Login and verify
```

## Support Files

- `ROLE_BASED_ACCESS_CONTROL.md` - Full documentation
- `SETUP_RBAC.md` - Setup guide
- `SUPER_ADMIN_FIX.md` - Super Admin bypass explanation
