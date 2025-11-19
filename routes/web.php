<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfileController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.update');


Route::middleware(['auth', 'prevent.back'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Students (Already added)
    Route::resource('students', StudentController::class);
    
    // Teachers
    Route::resource('teachers', TeacherController::class);
    
    // Classes Management Routes
    Route::resource('classes', ClassController::class);
    
    // Streams Management Routes
    Route::resource('sections', \App\Http\Controllers\SectionController::class);
    Route::post('sections/bulk-create', [\App\Http\Controllers\SectionController::class, 'bulkCreate'])->name('sections.bulk-create');
    
    // Grades (TODO)
    // Route::resource('grades', GradeController::class);
    
    // Fees (TODO)
    Route::resource('fees', FeeController::class);
    // Route::resource('payments', PaymentController::class);
    
    // Library (TODO) - Commented out until LibraryController is created
    // Route::resource('library', LibraryController::class);
    
    // Announcements (TODO) - Commented out until AnnouncementController is created
    // Route::resource('announcements', AnnouncementController::class);
    
    // Events (TODO) - Commented out until EventController is created
    // Route::resource('events', EventController::class);
    
    // Timetable Management Routes
    Route::resource('timetable', TimetableController::class);
    
    // Reports Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
    Route::get('/reports/academic', [ReportController::class, 'academic'])->name('reports.academic');
    Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
    Route::get('/reports/students', [ReportController::class, 'students'])->name('reports.students');
    
    // CSV Export Routes
    Route::get('/reports/students/export-csv', [ReportController::class, 'exportStudentsCSV'])->name('reports.students.export-csv');
    Route::get('/reports/attendance/export-csv', [ReportController::class, 'exportAttendanceCSV'])->name('reports.attendance.export-csv');
    Route::get('/reports/academic/export-csv', [ReportController::class, 'exportAcademicCSV'])->name('reports.academic.export-csv');
    Route::get('/reports/financial/export-csv', [ReportController::class, 'exportFinancialCSV'])->name('reports.financial.export-csv');
    
    // Settings Routes
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    
    // Audit Logs Routes
    Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/audit/{auditLog}', [AuditLogController::class, 'show'])->name('audit.show');
    
    // User Management Routes
    Route::resource('users', UserController::class);
    
    // Role Management Routes
    Route::resource('roles', RoleController::class);
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/permissions', [ProfileController::class, 'permissions'])->name('profile.permissions');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth'])->group(function () {
    // Student Management Routes
    Route::resource('students', StudentController::class);
    
    // Additional student routes
    Route::get('/students/export/csv', [StudentController::class, 'export'])->name('students.export');
    Route::post('/students/bulk-action', [StudentController::class, 'bulkAction'])->name('students.bulk-action');
    Route::get('/students/sections/{classId}', [StudentController::class, 'getSectionsByClass'])->name('students.sections');
    Route::get('/students/{student}/print-id', [StudentController::class, 'printIdCard'])->name('students.print-id');
});


Route::middleware(['auth'])->group(function () {
    // Teacher Management Routes
    Route::resource('teachers', TeacherController::class);
    
    // Additional teacher routes
    Route::get('/teachers/export/csv', [TeacherController::class, 'export'])->name('teachers.export');
    Route::post('/teachers/bulk-action', [TeacherController::class, 'bulkAction'])->name('teachers.bulk-action');
    Route::post('/teachers/{teacher}/assign-classes', [TeacherController::class, 'assignClasses'])->name('teachers.assign-classes');
});




Route::middleware(['auth'])->group(function () {
    // ✅ Specific routes first
    Route::get('/attendance/reports', [AttendanceController::class, 'reports'])->name('attendance.reports');
    Route::get('/attendance/daily-summary', [AttendanceController::class, 'dailySummary'])->name('attendance.daily-summary');
    Route::get('/attendance/export', [AttendanceController::class, 'export'])->name('attendance.export');
    Route::get('/attendance/student/{student}/history', [AttendanceController::class, 'studentHistory'])->name('attendance.student-history');

    // ✅ Main attendance routes (placed *after* specific routes)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::post('/attendance/bulk-mark', [AttendanceController::class, 'bulkMark'])->name('attendance.bulk-mark');
});


Route::middleware(['auth'])->group(function () {
    // Grade Management Routes
    Route::get('/grades/reports', [GradeController::class, 'reports'])->name('grades.reports');
    Route::get('/grades/student/{student}/report', [GradeController::class, 'studentReport'])->name('grades.student-report');
    Route::resource('grades', GradeController::class);
});

Route::middleware(['auth'])->group(function () {
    // Assessment Management Routes
    Route::resource('assessments', AssessmentController::class);
});

Route::middleware(['auth'])->group(function () {
    // Library Management Routes
    Route::get('/library/issues', [LibraryController::class, 'issues'])->name('library.issues');
    Route::get('/library/issue-form', [LibraryController::class, 'issueForm'])->name('library.issue-form');
    Route::post('/library/issue-book', [LibraryController::class, 'issueBook'])->name('library.issue-book');
    Route::post('/library/return/{issue}', [LibraryController::class, 'returnBook'])->name('library.return');
    Route::resource('library', LibraryController::class);
});

Route::middleware(['auth'])->group(function () {
    // Announcement Management Routes
    Route::resource('announcements', AnnouncementController::class);
});

Route::middleware(['auth'])->group(function () {
    // Event Management Routes
    Route::resource('events', EventController::class);
});

Route::middleware(['auth'])->group(function () {
    // Expense Management Routes
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class);
    Route::patch('/expenses/{expense}/approve', [\App\Http\Controllers\ExpenseController::class, 'approve'])->name('expenses.approve');
    Route::patch('/expenses/{expense}/reject', [\App\Http\Controllers\ExpenseController::class, 'reject'])->name('expenses.reject');
    Route::patch('/expenses/{expense}/mark-paid', [\App\Http\Controllers\ExpenseController::class, 'markAsPaid'])->name('expenses.mark-paid');
});


Route::middleware(['auth'])->group(function () {
    
    // Fee Management Routes
    Route::prefix('fees')->name('fees.')->group(function () {
        // Fee Structures
        Route::get('/', [FeeController::class, 'index'])->name('index');
        Route::get('/create', [FeeController::class, 'create'])->name('create');
        Route::post('/', [FeeController::class, 'store'])->name('store');
        
        // Student Fees (Move these BEFORE the wildcard route)
        Route::get('/student-fees/list', [FeeController::class, 'studentFees'])->name('student-fees');
        Route::get('/student/{student}/payment', [FeeController::class, 'showPaymentForm'])->name('payment-form');
        Route::post('/student/{student}/payment', [FeeController::class, 'recordPayment'])->name('record-payment');
        
        // Reports & Exports
        Route::get('/reports/defaulters', [FeeController::class, 'defaulters'])->name('defaulters');
        Route::get('/reports/financial', [FeeController::class, 'reports'])->name('reports');
        Route::get('/reports/export', [FeeController::class, 'exportPayments'])->name('export-payments');
        
        // Receipt
        Route::get('/payment/{payment}/receipt', [FeeController::class, 'printReceipt'])->name('receipt');
        
        // Wildcard route - MUST be last
        Route::get('/{fee}', [FeeController::class, 'show'])->name('show');
    });
});