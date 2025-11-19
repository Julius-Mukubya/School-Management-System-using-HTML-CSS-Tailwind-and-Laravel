<!-- Sidebar -->
<aside id="sidebar"
    class="fixed md:static transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out bg-white dark:bg-gray-800 text-gray-800 dark:text-white w-64 h-screen flex flex-col z-40 shadow-lg">
    <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
        <h1 class="text-xl font-semibold">
            @php
                $schoolName = \App\Models\Setting::where('setting_key', 'school_name')->first();
            @endphp
            {{ $schoolName ? $schoolName->setting_value : 'School Admin' }}
        </h1>
        <button id="sidebar-toggle" class="md:hidden">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex-1 overflow-y-auto p-4">
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('dashboard') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">dashboard</span> 
                    Dashboard
                </a>
            </li>

            <!-- Students -->
            @can('students.view')
            <li>
                <a href="{{ route('students.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('students.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">group</span> 
                    Students
                </a>
            </li>
            @endcan

            <!-- Teachers -->
            @can('teachers.view')
            <li>
                <a href="{{ route('teachers.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('teachers.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">co_present</span> 
                    Teachers
                </a>
            </li>
            @endcan

            <!-- Classes -->
            @can('classes.view')
            <li>
                <a href="{{ route('classes.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('classes.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">school</span> 
                    Classes
                </a>
            </li>
            @endcan

            <!-- Streams -->
            @can('sections.view')
            <li>
                <a href="{{ route('sections.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('sections.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">stream</span> 
                    Streams
                </a>
            </li>
            @endcan

            <!-- Timetable -->
            @can('timetable.view')
            <li>
                <a href="{{ route('timetable.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('timetable.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">schedule</span> 
                    Timetable
                </a>
            </li>
            @endcan

            <!-- Attendance -->
            @can('attendance.view')
            <li>
                <a href="{{ route('attendance.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('attendance.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">fact_check</span> 
                    Attendance
                </a>
            </li>
            @endcan

            <!-- Assessments -->
            @can('assessments.view')
            <li>
                <a href="{{ route('assessments.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('assessments.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">assignment</span> 
                    Assessments
                </a>
            </li>
            @endcan

            <!-- Grades -->
            @can('grades.view')
            <li>
                <a href="{{ route('grades.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('grades.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">grade</span> 
                    Grades
                </a>
            </li>
            @endcan

            <!-- Fees -->
            @can('fees.view')
            <li>
                <a href="{{ route('fees.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('fees.*') || request()->routeIs('payments.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">payments</span> 
                    Fees & Payments
                </a>
            </li>
            @endcan

            <!-- Expenses -->
            @can('expenses.view')
            <li>
                <a href="{{ route('expenses.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('expenses.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">receipt_long</span> 
                    Expenses
                </a>
            </li>
            @endcan

            <!-- Library -->
            @can('library.view')
            <li>
                <a href="{{ route('library.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('library.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">menu_book</span> 
                    Library
                </a>
            </li>
            @endcan

            <!-- Announcements -->
            @can('announcements.view')
            <li>
                <a href="{{ route('announcements.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('announcements.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">campaign</span> 
                    Announcements
                </a>
            </li>
            @endcan

            <!-- Events -->
            @can('events.view')
            <li>
                <a href="{{ route('events.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('events.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">event</span> 
                    Events
                </a>
            </li>
            @endcan

            <!-- Divider -->
            <li class="my-4 border-t border-gray-200 dark:border-gray-700"></li>

            <!-- Reports -->
            @can('reports.view')
            <li>
                <a href="{{ route('reports.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('reports.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">bar_chart</span> 
                    Reports
                </a>
            </li>
            @endcan

            <!-- User Management -->
            @can('users.view')
            <li>
                <a href="{{ route('users.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('users.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">people</span> 
                    Users
                </a>
            </li>
            @endcan

            <!-- Role Management -->
            @can('roles.view')
            <li>
                <a href="{{ route('roles.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('roles.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">admin_panel_settings</span> 
                    Roles
                </a>
            </li>
            @endcan

            <!-- Settings -->
            @can('settings.view')
            <li>
                <a href="{{ route('settings.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('settings.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">settings</span> 
                    Settings
                </a>
            </li>
            @endcan

            <!-- Audit Logs -->
            @can('audit.view')
            <li>
                <a href="{{ route('audit.index') }}" 
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ request()->routeIs('audit.*') ? 'bg-[#f5ede3] dark:bg-[#7a5f3a]/30 text-[#be9a6c] dark:text-[#d4b894]' : '' }}">
                    <span class="material-symbols-outlined">history</span> 
                    Audit Logs
                </a>
            </li>
            @endcan
        </ul>
    </nav>

    <!-- User Info at Bottom -->
    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
        <a href="{{ route('profile.show') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition mb-2">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#be9a6c] to-[#a68558] flex items-center justify-center shadow-md">
                <span class="text-white font-bold text-lg">
                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                </span>
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ auth()->user()->username }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ auth()->user()->roles->first()->role_name ?? 'User' }}
                </p>
            </div>
            <span class="material-symbols-outlined text-gray-400">chevron_right</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 dark:text-red-400 transition">
                <span class="material-symbols-outlined">logout</span>
                <span class="text-sm font-medium">Logout</span>
            </button>
        </form>
    </div>
</aside>