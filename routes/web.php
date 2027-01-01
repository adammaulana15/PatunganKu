<?php

use App\Http\Controllers\Admin\BillController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DuesTypeController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Member\MemberAreaController;
use App\Http\Controllers\PaymentProofController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view()->exists('landing') ? view('landing') : 'Backend Tahap 2 aktif.')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route(
        auth()->user()->isAdmin() ? 'admin.dashboard' : 'member.dashboard'
    ))->name('dashboard');
    Route::controller(\App\Http\Controllers\PhotoController::class)->group(function () {
        Route::get('/foto-profil', 'edit')->name('photo.edit');
        Route::get('/foto-saya', 'show')->name('photo.show');
        Route::post('/foto-profil', 'update')->name('photo.update');
        Route::delete('/foto-profil', 'destroy')->name('photo.destroy');
    });
    Route::get('/payment-proofs/{bill}', PaymentProofController::class)->name('payment-proofs.show');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('members', MemberController::class)->except('show');
        Route::resource('bills', BillController::class)->except('show');
        Route::controller(DuesTypeController::class)->prefix('iuran/{type}')->name('dues.')->group(function () {
            Route::get('/', 'show')->name('show');
            Route::get('/edit', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
            Route::delete('/', 'destroy')->name('destroy');
            Route::post('/tagih', 'generate')->name('generate');
        });
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{bill}', [PaymentController::class, 'show'])->name('payments.show');
        Route::post('/payments/{bill}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{bill}/reject', [PaymentController::class, 'reject'])->name('payments.reject');
        Route::resource('transactions', TransactionController::class)->except('show');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/reports/csv', [ReportController::class, 'csv'])->name('reports.csv');
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    Route::middleware('role:member')->prefix('member')->name('member.')->controller(MemberAreaController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/profile', 'profile')->name('profile');
        Route::put('/profile', 'updateProfile')->name('profile.update');
        Route::get('/bills', 'bills')->name('bills');
        Route::get('/history', 'history')->name('history');
        Route::get('/transparency', 'transparency')->name('transparency');
        Route::get('/bills/{bill}/pay', 'payForm')->name('pay.form');
        Route::post('/bills/{bill}/pay', 'pay')->name('pay');
    });
});

Route::prefix('superadmin')->name('super.')->controller(\App\Http\Controllers\Super\SuperController::class)->group(function () {
    Route::get('/login', 'loginForm')->name('login');
    Route::post('/login', 'login')->middleware('throttle:5,1');

    Route::middleware(\App\Http\Middleware\SuperAdmin::class)->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/users', 'users')->name('users');
        Route::delete('/users/{user}', 'destroyUser')->name('users.destroy');
        Route::get('/groups', 'groups')->name('groups');
        Route::get('/groups/{id}', 'group')->name('group');
        Route::post('/groups/{id}/extend', 'extend')->name('group.extend');
        Route::delete('/groups/{id}', 'destroyGroup')->name('group.destroy');
    });
});

Route::post('/masukan', [\App\Http\Controllers\FeedbackController::class, 'store'])
    ->middleware('throttle:5,10,feedback')->name('feedback.store');

Route::prefix('superadmin/masukan')->name('super.feedback')->middleware(\App\Http\Middleware\SuperAdmin::class)
    ->controller(\App\Http\Controllers\FeedbackController::class)->group(function () {
        Route::get('/', 'index');
        Route::patch('/{id}', 'read')->name('.read');
        Route::delete('/{id}', 'destroy')->name('.destroy');
    });

Route::middleware(['auth', 'throttle:120,1,chat'])->prefix('chat')->name('chat.')->controller(\App\Http\Controllers\ChatController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/messages', 'messages')->name('messages');
    Route::post('/messages', 'send')->name('send');
    Route::delete('/messages/{id}', 'destroy')->name('destroy');
    Route::post('/messages/{id}/pin', 'pin')->name('pin');
});

// Developer hanya dapat mengakses chat grup, bukan chat pribadi.
Route::prefix('superadmin/chat/{group}')->name('super.chat.')->middleware(\App\Http\Middleware\SuperAdmin::class)
    ->controller(\App\Http\Controllers\ChatController::class)->group(function () {
        Route::get('/', 'developer')->name('index');
        Route::get('/messages', 'developerMessages')->name('messages');
        Route::post('/messages', 'developerSend')->name('send');
    });
