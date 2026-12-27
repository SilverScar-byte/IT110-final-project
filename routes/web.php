<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', PortfolioController::class)->name('home');
Route::post('contact', [ContactMessageController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

Route::middleware(['auth', 'can:owner', 'verified'])->prefix('dashboard')->group(function () {
    Route::get('/', fn () => Inertia::render('Dashboard'))->name('dashboard');
    Route::get('inbox', [ContactMessageController::class, 'index'])->name('inbox.index');
    Route::patch('inbox/{message}/read', [ContactMessageController::class, 'markRead'])->whereNumber('message')->name('inbox.read');
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::patch('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
