<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NewsController::class, 'index'])->name('home');

Route::resource('news', NewsController::class)->middleware('auth')->except(['index', 'show']);
Route::resource('news', NewsController::class)->only(['index', 'show']);

Route::resource('comments', CommentController::class)->only(['store', 'destroy'])->middleware('auth');

Route::get('/dashboard', function () {
    return redirect()->route('news.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';