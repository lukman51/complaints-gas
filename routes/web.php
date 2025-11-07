<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🟢 Public pages (no login required)
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'store'])->name('store');

// 🔒 Admin pages (require login)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [HomeController::class, 'admin'])->name('admin');
    Route::get('/admin/edit/{id}', [HomeController::class, 'edit'])->name('admin.edit');
    Route::post('/admin/update/{id}', [HomeController::class, 'update'])->name('admin.update');
    Route::get('/admin/delete/{id}', [HomeController::class, 'destroy'])->name('admin.delete');
});

// 🚪 Dashboard from Breeze (optional)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// ✨ Include Breeze’s authentication routes
require __DIR__.'/auth.php';
