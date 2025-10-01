<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\FigureController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/tokoh-kementrian', [FigureController::class, 'index'])->name('figure.index');

Route::get('/figures/data', [FigureController::class, 'getData'])->name('figure.data');

Route::get('/figures/create', [FigureController::class, 'create'])->name('figure.create');
Route::post('/figures', [FigureController::class, 'store'])->name('figure.store');
Route::get('/figures/{figure}/edit', [FigureController::class, 'edit'])->name('figure.edit');
Route::put('/figures/{figure}', [FigureController::class, 'update'])->name('figure.update');
Route::delete('/figures/{figure}', [FigureController::class, 'destroy'])->name('figure.destroy');

Route::get('/import', [FigureController::class, 'import'])->name('import.data');
Route::post('/import/excel', [FigureController::class, 'figuresImport'])->name('figures.import.excel');
Route::get('/import/template', [FigureController::class, 'figuresTemplate'])->name('figures.template');

Route::post('/import/sql', [FigureController::class, 'figuresImportSql'])->name('figures.import.sql');

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

require __DIR__.'/auth.php';