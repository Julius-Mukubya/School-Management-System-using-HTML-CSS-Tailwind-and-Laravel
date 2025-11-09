# Complete Permissions List

## All Permissions That Should Appear in Roles/Edit

After running `php artisan db:seed --class=PermissionSeeder`, you should see these permissions grouped by module:

---

### 📊 Dashboard (1)
- ✓ view

---

### 👥 Students (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### 👨‍🏫 Teachers (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### 🏫 Classes (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### ✅ Attendance (3)
- ✓ view
- ✓ mark
- ✓ edit

---

### 📝 Assessments (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### 🎓 Grades (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### 💰 Fees (5)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete
- ✓ collect

---

### 📚 Library (5)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete
- ✓ issue

---

### 📢 Announcements (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### 📅 Events (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### 🕐 Timetable (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### 📊 Reports (4)
- ✓ view
- ✓ academic
- ✓ financial
- ✓ attendance

---

### 👤 Users (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### 🔐 Roles (4)
- ✓ view
- ✓ create
- ✓ edit
- ✓ delete

---

### ⚙️ Settings (2)
- ✓ view
- ✓ edit

---

### 📜 Audit (1)
- ✓ view

---

## Total: 80+ Permissions

## How They Appear in the UI

When you go to `/roles/edit/{id}`, you'll see them organized like this:

```
Permissions (80)                    [Select All] [Deselect All]

┌─────────────────────────────────────────────────────────┐
│                                                         │
│  📊 dashboard (1)                      [Toggle All]    │
│  ☐ view                                                │
│                                                         │
│  👥 students (4)                       [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  👨‍🏫 teachers (4)                      [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  🏫 classes (4)                        [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  ✅ attendance (3)                     [Toggle All]    │
│  ☐ view    ☐ mark    ☐ edit                           │
│                                                         │
│  📝 assessments (4)                    [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  🎓 grades (4)                         [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  💰 fees (5)                           [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete  ☐ collect │
│                                                         │
│  📚 library (5)                        [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete  ☐ issue   │
│                                                         │
│  📢 announcements (4)                  [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  📅 events (4)                         [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  🕐 timetable (4)                      [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  📊 reports (4)                        [Toggle All]    │
│  ☐ view    ☐ academic  ☐ financial  ☐ attendance     │
│                                                         │
│  👤 users (4)                          [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  🔐 roles (4)                          [Toggle All]    │
│  ☐ view    ☐ create    ☐ edit    ☐ delete            │
│                                                         │
│  ⚙️ settings (2)                       [Toggle All]    │
│  ☐ view    ☐ edit                                     │
│                                                         │
│  📜 audit (1)                          [Toggle All]    │
│  ☐ view                                                │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

## If You're Missing Permissions

### Currently Missing:
- classes (4 permissions)
- timetable (4 permissions)
- Possibly others

### To Fix:
```bash
# Run the seeder
php artisan db:seed --class=PermissionSeeder

# Clear cache
php artisan cache:clear

# Verify
php artisan permissions:check
```

### Expected Output After Seeding:
```
Checking Permission System...

Permissions in database: 80
✓ Permissions are seeded

Roles in database: 5
✓ Roles exist

Permission Breakdown:
  dashboard: 1 permissions
  students: 4 permissions
  teachers: 4 permissions
  classes: 4 permissions      ← Should appear
  attendance: 3 permissions
  assessments: 4 permissions
  grades: 4 permissions
  fees: 5 permissions
  library: 5 permissions
  announcements: 4 permissions
  events: 4 permissions
  timetable: 4 permissions    ← Should appear
  reports: 4 permissions
  users: 4 permissions
  roles: 4 permissions
  settings: 2 permissions
  audit: 1 permissions

Roles with Permission Counts:
  Super Admin: 80 permissions
  Admin: 77 permissions
  Teacher: 15 permissions
  Student: 6 permissions
  Bursar: 7 permissions

✓ Permission system is properly configured!
```

## Matching Sidebar Menu Items

These permissions match the sidebar menu items:

| Sidebar Item | Permissions Module |
|--------------|-------------------|
| Dashboard | dashboard.* |
| Students | students.* |
| Teachers | teachers.* |
| Classes | classes.* ← **You need this** |
| Timetable | timetable.* ← **You need this** |
| Attendance | attendance.* |
| Assessments | assessments.* |
| Grades | grades.* |
| Fees & Payments | fees.* |
| Library | library.* |
| Announcements | announcements.* |
| Events | events.* |
| Reports | reports.* |
| Users | users.* |
| Roles | roles.* |
| Settings | settings.* |
| Audit Logs | audit.* |

## Summary

You should have **80+ permissions** covering all features in your admin dashboard. If you're missing any (especially classes and timetable), run the seeder command:

```bash
php artisan db:seed --class=PermissionSeeder
```

Then refresh your browser and check `/roles/edit/{id}` again!
