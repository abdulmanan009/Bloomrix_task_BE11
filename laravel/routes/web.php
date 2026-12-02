<?php

use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/about', [PortalController::class, 'about'])->name('about');
Route::get('/services', [PortalController::class, 'services'])->name('services');
Route::get('/contact', [PortalController::class, 'contact'])->name('contact');
