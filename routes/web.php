<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\FileController;
use App\Models\File;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard',[
      'stats' => [
            'files' => File::where('user_id', Auth::id())
                ->where('type', 'file')
                ->count(),

            'folders' => File::where('user_id', Auth::id())
                ->where('type', 'folder')
                ->count(),
        ]
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
 Route::get('/files',           [FileController::class, 'index'])->name('files.index');
    Route::post('/files',          [FileController::class, 'store'])->name('files.store');
    Route::get('/files/{id}',      [FileController::class, 'show'])->name('files.show');
    Route::put('/files/{id}',      [FileController::class, 'update'])->name('files.update');
    Route::delete('/files/{id}',   [FileController::class, 'destroy'])->name('files.destroy');

});

require __DIR__.'/auth.php';
