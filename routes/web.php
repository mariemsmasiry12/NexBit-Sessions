<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LearningRoomController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;


Route::get('/', fn () => view('welcome'))->name('home');

// تغيير لغة لوحة الأدمن
Route::get('/admin-locale/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['ar', 'en'], true), 404);

    session(['admin_locale' => $locale]);

    return back();
})->name('admin.locale');

// الضيوف
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1');

    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

// المسجّلين
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/student', StudentDashboardController::class)
        ->middleware(EnsureRole::class.':student')->name('student.home');

    // غرفة التعلّم: المشاهدة للطالب والمدرّس صاحب الكورس والأدمن والمرشد (الصلاحية في ModulePolicy)
    Route::get('/learn/{module}', [LearningRoomController::class, 'show'])->name('learn.show');
    Route::get('/learn/attachments/{attachment}', [LearningRoomController::class, 'download'])->name('learn.attachments.download');

    // التقدّم والملاحظات للطالب بس
    Route::middleware(EnsureRole::class.':student')->group(function () {
        Route::post('/learn/{module}/progress', [LearningRoomController::class, 'progress'])
            ->middleware('throttle:120,1')->name('learn.progress');
        Route::post('/learn/{module}/complete', [LearningRoomController::class, 'complete'])->name('learn.complete');
        Route::put('/learn/{module}/note', [LearningRoomController::class, 'saveNote'])->name('learn.note');
    });

    Route::get('/teacher', [DashboardController::class, 'panel'])
        ->middleware(EnsureRole::class.':teacher')->name('teacher.home');
    
});
