<?php

use App\Http\Controllers\Dashboard;
use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Route;

Route::get('/', [Dashboard::class, 'index'])->name('home');
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
