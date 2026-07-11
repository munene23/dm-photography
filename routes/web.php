<?php

use App\Http\Controllers\GalleryController;
use Illuminate\Support\Facades\Route;

Route::get('/',        [GalleryController::class, 'home'])->name('home');
Route::get('/gallery', [GalleryController::class, 'gallery'])->name('gallery');
Route::get('/quote', [GalleryController::class, 'quote'])->name('quote');
Route::post('/quote', [GalleryController::class, 'submitQuote'])->name('quote.submit');
Route::get('/book', [GalleryController::class, 'book'])->name('book');
Route::post('/book', [GalleryController::class, 'submitBook'])->name('book.submit');
Route::get('/about', [GalleryController::class, 'about'])->name('about');
