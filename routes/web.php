<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleDriveController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/google/connect', [GoogleDriveController::class, 'redirectToGoogle'])->name('google.connect');
Route::get('/google/callback', [GoogleDriveController::class, 'handleGoogleCallback'])->name('google.callback');
