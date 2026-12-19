<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/jadwal-dokter', [PublicController::class, 'schedules'])->name('public.schedules');
Route::get('/cek-antrean', [PublicController::class, 'status'])->name('public.status');
Route::get('/ambil-antrean', [PublicController::class, 'takeForm'])->name('public.take');
Route::post('/ambil-antrean', [PublicController::class, 'take'])->middleware('throttle:10,1')->name('public.take.store');
Route::get('/captcha', [PublicController::class, 'captcha'])->middleware('throttle:30,1')->name('public.captcha');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('doctors', DoctorController::class)->except('show');
    Route::resource('patients', PatientController::class)->except('show');
    Route::resource('schedules', ScheduleController::class)->except('show');

    Route::get('/queues', [QueueController::class, 'index'])->name('queues.index');
    Route::get('/queues/create', [QueueController::class, 'create'])->name('queues.create');
    Route::post('/queues', [QueueController::class, 'store'])->name('queues.store');
    Route::patch('/queues/{queue}/status', [QueueController::class, 'updateStatus'])->name('queues.status');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});