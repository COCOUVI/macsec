<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.index');
})->name('accueil');;
Route::get('/about', fn() => view('layouts.about'))->name('about');
Route::get('/contact', fn() => view('layouts.contact'))->name('contact');
Route::get('/formations', fn() => view('layouts.formations'))->name('formations');
Route::get('/services', fn() => view('layouts.services'))->name('services');

