<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/paket/{package}', [FrontController::class, 'show'])->name('paket.show');
Route::get('/haji-khusus', function () {
    return view('haji-khusus');
})->name('haji-khusus');
Route::get('/badal-umroh', function () {
    return view('badal-umroh');
})->name('badal-umroh');
Route::get('/paket', [FrontController::class, 'paket'])->name('paket');

// Grup Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('packages', PackageController::class);
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        if (\Illuminate\Support\Facades\Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        
        $packages = \App\Models\Package::where('is_active', true)->latest()->take(6)->get();
        return view('dashboard', compact('packages'));
    })->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
