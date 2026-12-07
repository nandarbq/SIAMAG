<?php

use App\Http\Controllers\Admin\ReportExportController;
use App\Http\Controllers\AttendancePhotoController;
use App\Http\Controllers\AttendanceSelfieController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveAttachmentController;
use App\Http\Controllers\LogbookPhotoController;
use App\Http\Controllers\Mahasiswa\LogbookExportController;
use App\Http\Controllers\ProfilePhotoController;
use App\Livewire\Admin\Announcements\Index as AnnouncementIndex;
use App\Livewire\Admin\Attendances\Index as AttendanceIndex;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Holidays\Index as HolidayIndex;
use App\Livewire\Admin\Leaves\Index as LeaveIndex;
use App\Livewire\Admin\Logbooks\Index as LogbookIndex;
use App\Livewire\Admin\Reports\Index as ReportIndex;
use App\Livewire\Admin\Settings\AdminAccounts;
use App\Livewire\Admin\Settings\AdminForm;
use App\Livewire\Admin\Settings\Index as SettingIndex;
use App\Livewire\Admin\Students\Form as StudentForm;
use App\Livewire\Admin\Students\Index as StudentIndex;
use App\Livewire\Admin\Students\Show as StudentShow;
use App\Livewire\Mahasiswa\Attendance\Index as StudentAttendance;
use App\Livewire\Mahasiswa\Dashboard as MahasiswaDashboard;
use App\Livewire\Mahasiswa\Leaves\Index as StudentLeave;
use App\Livewire\Mahasiswa\Logbooks\Index as StudentLogbook;
use App\Livewire\Mahasiswa\Profile as StudentProfile;
use App\Models\InternGroup;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route(auth()->user()->dashboardRoute())
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/attendance/selfie', AttendanceSelfieController::class)
        ->middleware(['role:mahasiswa', 'throttle:10,1'])
        ->name('attendance.selfie');

    Route::get('/attendance/{attendance}/photo/{type}', AttendancePhotoController::class)
        ->middleware('role:admin')
        ->name('attendance.photo');

    Route::get('/leaves/{leave}/attachment', LeaveAttachmentController::class)->name('leave.attachment');

    Route::get('/logbooks/{logbook}/photo', LogbookPhotoController::class)->name('logbook.photo');

    Route::get('/users/{user}/photo', ProfilePhotoController::class)->name('user.photo');
});

Route::middleware(['auth', 'role:admin', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboard::class)->name('dashboard');

        Route::get('/groups', fn () => redirect()->route('admin.students', ['tab' => 'groups']))->name('groups');
        Route::get('/groups/create', fn () => redirect()->route('admin.students', ['tab' => 'groups', 'new' => 1]));
        Route::get('/groups/{group}', fn (InternGroup $group) => redirect()->route('admin.students', ['tab' => 'groups', 'group' => $group->id]));
        Route::get('/groups/{group}/edit', fn (InternGroup $group) => redirect()->route('admin.students', ['tab' => 'groups', 'group' => $group->id, 'edit' => 1]));

        Route::get('/students', StudentIndex::class)->name('students');
        Route::get('/students/create', StudentForm::class)->name('students.create');
        Route::get('/students/{student}', StudentShow::class)->name('students.show');
        Route::get('/students/{user}/edit', StudentForm::class)->name('students.edit');

        Route::get('/attendances', AttendanceIndex::class)->name('attendances');

        Route::get('/logbooks', LogbookIndex::class)->name('logbooks');

        Route::get('/leaves', LeaveIndex::class)->name('leaves');

        Route::get('/holidays', HolidayIndex::class)->name('holidays');

        Route::get('/announcements', AnnouncementIndex::class)->name('announcements');

        Route::get('/settings', SettingIndex::class)->name('settings');

        Route::get('/reports', ReportIndex::class)->name('reports');
        Route::get('/reports/excel', [ReportExportController::class, 'excel'])->name('reports.excel');
        Route::get('/reports/pdf', [ReportExportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/reports/word', [ReportExportController::class, 'word'])->name('reports.word');

        Route::get('/admins', AdminAccounts::class)->name('admins');
        Route::get('/admins/create', AdminForm::class)->name('admins.create');
        Route::get('/admins/{admin}/edit', AdminForm::class)->name('admins.edit');
    });

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/', MahasiswaDashboard::class)->name('dashboard');

        Route::get('/attendance', StudentAttendance::class)->name('attendance');

        Route::get('/logbooks', StudentLogbook::class)->name('logbooks');
        Route::get('/logbooks/word', [LogbookExportController::class, 'word'])->name('logbooks.word');
        Route::get('/logbooks/pdf', [LogbookExportController::class, 'pdf'])->name('logbooks.pdf');

        Route::get('/leaves', StudentLeave::class)->name('leaves');

        Route::get('/profile', StudentProfile::class)->name('profile');
    });
