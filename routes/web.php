<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JenisSepedaController;
use App\Http\Controllers\SepedaController;
use App\Http\Controllers\PenyewaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Profile routes (accessible to all authenticated users)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin only routes - Sistem Penyewaan Sepeda
    Route::middleware('admin')->group(function () {
        // Jenis Sepeda routes
        Route::resource('jenis-sepeda', JenisSepedaController::class);

        // Sepeda routes
        Route::resource('sepeda', SepedaController::class);

        // Penyewaan routes - admin full access
        Route::post('penyewaan', [PenyewaanController::class, 'store'])->name('penyewaan.store');
        Route::put('penyewaan/{penyewaan}', [PenyewaanController::class, 'update'])->name('penyewaan.update');
        Route::delete('penyewaan/{penyewaan}', [PenyewaanController::class, 'destroy'])->name('penyewaan.destroy');
       
    });

    // Penyewaan routes - accessible for all authenticated users (filtered by role in controller)
    Route::get('penyewaan', [PenyewaanController::class, 'index'])->name('penyewaan.index');
    Route::get('penyewaan/history', [PenyewaanController::class, 'history'])->name('penyewaan.history');
    Route::get('penyewaan/create', [PenyewaanController::class, 'create'])->name('penyewaan.create');
    Route::get('penyewaan/{penyewaan}', [PenyewaanController::class, 'show'])->name('penyewaan.show');
    Route::get('penyewaan/{penyewaan}/pengembalian', [PenyewaanController::class, 'editPengembalian'])->name('penyewaan.editPengembalian');
    Route::put('penyewaan/{penyewaan}/pengembalian', [PenyewaanController::class, 'updatePengembalian'])->name('penyewaan.updatePengembalian');

    // User only routes (regular users)
    Route::middleware('user')->group(function () {
        // My rentals
        Route::get('/my-rentals', function () {
            return view('user.my-rentals');
        })->name('my-rentals');
    });
});

require __DIR__.'/auth.php';
