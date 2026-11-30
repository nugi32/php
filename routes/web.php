<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::inertia('/', 'main')->name('home');
Route::inertia('/insert', 'insert')->name('insert');

Route::post('/insert', [ContactController::class, 'store'])->name('contacts.store');

Route::get('/', [ContactController::class, 'index'])->name('contact.index');