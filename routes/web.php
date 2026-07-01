<?php

use App\Livewire\DashboardManager;
use App\Http\Controllers\PublicProfileController;

use App\Http\Controllers\CvExportController;

Route::view('/', 'welcome');

Route::get('/u/{nim}', [PublicProfileController::class, 'show'])->name('public.profile');
Route::get('/u/{nim}/cv', [CvExportController::class, 'download'])->name('public.cv');

Route::get('dashboard', DashboardManager::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
