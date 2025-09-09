<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/google/login', [GoogleController::class, 'login']); // Google OAuth login
Route::get('/google/callback', [GoogleController::class, 'callback']); // Google redirect URL
Route::post('/upload-pdf', [GoogleController::class, 'uploadPDF']); // Handle upload
Route::get('/upload-form', [HomeController::class, 'uploadSheet']); // PDF upload form
