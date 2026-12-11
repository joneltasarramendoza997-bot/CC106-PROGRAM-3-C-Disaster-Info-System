<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EvacuationCenterController;
use App\Http\Controllers\Admin\GuideController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/guides', [PageController::class, 'guides'])->name('guides');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::get('/evacuation', [PageController::class, 'evacuation'])->name('evacuation');
Route::get('/announcements', [PageController::class, 'announcements'])->name('announcements');

Route::get('/admin/login', [SessionController::class, 'create'])->name('login');
Route::post('/admin/login', [SessionController::class, 'store'])->middleware('throttle:5,1');
Route::post('/admin/logout', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');

// This group protects every admin page and form.
Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-content'])->group(function () {
    Route::get('/', DashboardController::class)->name('home');
    Route::resource('guides', GuideController::class)->except('show');
    Route::resource('contacts', ContactController::class)->except('show');
    Route::resource('evacuation-centers', EvacuationCenterController::class)
        ->parameters(['evacuation-centers' => 'center'])
        ->except('show');
    Route::resource('announcements', AnnouncementController::class)->except('show');
});
