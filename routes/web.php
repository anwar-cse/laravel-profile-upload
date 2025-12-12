<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('/profile');
});

Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::post('/profile/upload', [ProfileController::class, 'upload'])->name('profile.upload');
