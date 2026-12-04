<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'login'])->middleware('guest')->name('login');
Route::post('/login', [PageController::class, 'processLogin'])->middleware('guest')->name('login.process');
Route::post('/logout', [PageController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])->name('pengelolaan');
    Route::post('/pengelolaan', [PageController::class, 'storeSetoran'])->name('pengelolaan.store');
    Route::get('/profile', [PageController::class, 'profile'])->name('profile');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/setoran/{id}/edit', [PageController::class, 'editSetoran'])->name('setoran.edit');
        Route::put('/setoran/{id}', [PageController::class, 'updateSetoran'])->name('setoran.update');
        Route::delete('/setoran/{id}', [PageController::class, 'deleteSetoran'])->name('setoran.delete');
    });
});
