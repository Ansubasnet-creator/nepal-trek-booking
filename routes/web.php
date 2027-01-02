<?php

use App\Http\Controllers\Admin\RegionController as AdminRegionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Agency\TrekController as AgencyTrekController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\TrekController;
use Illuminate\Support\Facades\Route;

// Everyone can see these, also without an account
Route::get('/', [RegionController::class, 'home']);
Route::get('/regions', [RegionController::class, 'index'])->name('regions.index');
Route::get('/regions/{region}', [RegionController::class, 'show'])->name('regions.show');
Route::get('/treks', [TrekController::class, 'index'])->name('treks.index');
Route::get('/treks/{trek}', [TrekController::class, 'show'])->name('treks.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Agency only: the "can" middleware checks the Gate and shows a 403 page to everyone else
Route::middleware(['auth', 'can:manage-treks'])->prefix('agency')->name('agency.')->group(function () {
    Route::resource('treks', AgencyTrekController::class)->except('show');
});

// Admin only
Route::middleware(['auth', 'can:manage-users'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
});

// Admin only: resource() makes the list, add, edit and delete routes
Route::middleware(['auth', 'can:manage-regions'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('regions', AdminRegionController::class)->except('show');
});

require __DIR__.'/auth.php';
