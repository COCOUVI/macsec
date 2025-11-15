<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.index');
})->name('accueil');;
Route::get('/about', fn() => view('layouts.about'))->name('about');
Route::get('/formations', fn() => view('layouts.formations'))->name('formations');
Route::get('/services', fn() => view('layouts.services'))->name('services');
use App\Http\Controllers\ContactController;

// Routes contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
