# Seed Permissions - Quick Guide

## The Issue

You're not seeing all permissions (like classes, timetable, etc.) in the roles/edit page because the permissions haven't been seeded into the database yet.

## Solution - Run This Command

Open your terminal and run:

```bash
php artisan db:seed --class=PermissionSeeder
```

This will create **all 80+ permissions** in your database.

## What This Does

The seeder will create permissions for:

✅ **Dashboard** (1 permission)
- dashboard.view

✅ **Students** (4 permissions)
- students.view, create, edit, delete

✅ **Teachers** (4 permissions)
- teachers.view, create, edit, delete

✅ **Classes** (4 permissions) ← **Missing in your system**
- classes.view, create, edit, delete

✅ **Attendance** (3 permissions)
- attendance.view, mark, edit

✅ **Assessments** (4 permissions)
- assessments.view, create, edit, delete

✅ **Grades** (4 permissions)
- grades.view, create, edit, delete

✅ **Fees** (5 permissions)
- fees.view, create, edit, delete, collect

✅ **Library** (5 permissions)
- library.view, create, edit, delete, issue

✅ **Announcements** (4 permissions)
- announcements.view, create, edit, delete

✅ **Events** (4 permissions)
- events.view, create, edit, delete

✅ **Timetable** (4 permissions) ← **Missing in your system**
- timetable.view, create, edit, delete

✅ **Reports** (4 permissions)
- reports.view, academic, financial, attendance

✅ **Users** (4 permissions)
- users.view, create, edit, delete

✅ **Roles** (4 permissions)
- roles.view, create, edit, delete

✅ **Settings** (2 permissions)
- settings.view, edit

✅ **Audit** (1 permission)
- audit.view

**Total: 80+ permissions**

## After Running the Seeder

1. **Clear Cache**
   ```bash
   php artisan cache:clear
   ```

2. **Verify Permissions Were Created**
   ```bash
   php artisan permissions:check
   ```
   
   You should see:
   ```
   Permissions in database: 80+
   ✓ Permissions are seeded
   
   Permission Breakdown:
     students: 4 permissions
     teachers: 4 permissions
     classes: 4 permissions  ← Should now appear
     timetable: 4 permissions  ← Should now appear
     ...
   ```

3. **Refresh Your Browser**
   - Go to `/roles/edit/{id}`
   - You should now see ALL permissions including:
     - classes (view, create, edit, delete)
     - timetable (view, create, edit, delete)
     - All other modules

## Automatic Permission Assignment

The seeder also automatically assigns permissions to existing roles:

### Super Admin
- Gets ALL permissions (but actually bypasses checks anyway)

### Admin
- Gets most permissions except:
  - roles.delete
  - users.delete
  - settings.edit

### Teacher
- Gets academic permissions:
  - students.view
  - classes.view
  - attendance (view, mark)
  - assessments (view, create, edit)
  - grades (view, create, edit)
  - library.view
  - announcements.view
  - events.view
  - timetable.view

### Student
- Gets view-only permissions:
  - dashboard.view
  - grades.view
  - library.view
  - announcements.view
  - events.view
  - timetable.view

### Bursar
- Gets financial permissions:
  - students.view
  - fees (all)
  - reports (view, financial)

## Troubleshooting

### "Class PermissionSeeder does not exist"
Make sure the file exists at: `database/seeders/PermissionSeeder.php`

### "SQLSTATE[23000]: Integrity constraint violation"
The seeder uses `firstOrCreate()` so it's safe to run multiple times. This error shouldn't occur.

### Still not seeing permissions?
1. Check database connection
2. Run: `php artisan tinker`
3. Type: `\App\Models\Permission::count()`
4. Should return > 0

### Permissions showing but not all of them?
The seeder might have failed partway. Run it again:
```bash
php artisan db:seed --class=PermissionSeeder --force
```

## Quick Test

After seeding, test with:

```bash
# Check total permissions
php artisan permissions:check

# Test a user's permissions
php artisan user:test-permissions your@email.com
```

## Summary

**Run this command now:**
```bash
php artisan db:seed --class=PermissionSeeder
```

Then refresh your browser and go to `/roles/edit/{id}` - you'll see all permissions including classes and timetable!
