<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PipelineController;
use App\Http\Controllers\Admin\VacancyController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\JobBoardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JobBoardController::class, 'home'])->name('home');
Route::get('/lowongan', [JobBoardController::class, 'index'])->name('jobs.index');
Route::get('/lowongan/{vacancy}', [JobBoardController::class, 'show'])->name('jobs.show');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [ApplicationController::class, 'dashboard'])->name('dashboard');
    Route::get('/lowongan/{vacancy}/lamar', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/lowongan/{vacancy}/lamar', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/lamaran', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/lamaran/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::delete('/lamaran/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('vacancies', VacancyController::class)->except('show');
    Route::get('pipeline', [PipelineController::class, 'index'])->name('pipeline');
    Route::get('applications/{application}', [PipelineController::class, 'show'])->name('applications.show');
    Route::patch('applications/{application}', [PipelineController::class, 'update'])->name('applications.update');
});
