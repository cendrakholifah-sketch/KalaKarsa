<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FocusSessionController;
use App\Http\Controllers\NotificationSettingController;
use App\Http\Controllers\ProkerController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('workspace') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/login/quick', [AuthController::class, 'quickLogin'])->name('login.quick');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/workspace', [DashboardController::class, 'index'])->name('workspace');
    Route::get('/prokers/export/csv', [DashboardController::class, 'exportProkersCsv'])->name('prokers.export.csv');
    Route::get('/prokers/export/print', [DashboardController::class, 'printProkers'])->name('prokers.export.print');

    Route::prefix('api')->group(function () {
        Route::get('/schedules', [ScheduleController::class, 'index']);
        Route::post('/schedules/check-conflict', [ScheduleController::class, 'checkConflict']);
        Route::post('/schedules', [ScheduleController::class, 'store']);
        Route::put('/schedules/{schedule}', [ScheduleController::class, 'update']);
        Route::patch('/schedules/{schedule}/toggle', [ScheduleController::class, 'toggleComplete']);
        Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy']);

        Route::get('/prokers', [ProkerController::class, 'index']);
        Route::post('/prokers', [ProkerController::class, 'store']);
        Route::put('/prokers/{proker}', [ProkerController::class, 'update']);
        Route::delete('/prokers/{proker}', [ProkerController::class, 'destroy']);

        Route::get('/focus-sessions', [FocusSessionController::class, 'index']);
        Route::post('/focus-sessions', [FocusSessionController::class, 'store']);

        Route::get('/notifications/upcoming', [NotificationSettingController::class, 'getUpcoming']);
        Route::put('/notifications/settings', [NotificationSettingController::class, 'updateSettings']);
        Route::post('/notifications/test-digest', [NotificationSettingController::class, 'sendTestDigest']);
    });
});
