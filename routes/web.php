<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleDriveController;

Route::get('/', function () {
    return view('welcome');
});

// Redirect user to Google for authentication
Route::get('/google/connect', [GoogleDriveController::class, 'redirectToGoogle'])
    ->name('google.connect');

// Handle Google's authentication response
Route::get('/google/callback', [GoogleDriveController::class, 'handleGoogleCallback'])
    ->name('google.callback');

// Display Google Drive Picker
Route::get('/google/picker', [GoogleDriveController::class, 'showGooglePicker'])
    ->name('google.picker');