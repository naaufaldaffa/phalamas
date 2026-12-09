<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

Route::view('/', 'pages.home')->name('company.home');
Route::view('/tentang', 'pages.about')->name('company.about');
Route::view('/layanan', 'pages.services')->name('company.services');
Route::get('/berita', [NewsController::class, 'index'])
    ->name('company.news');

Route::get('/berita/{article:slug}', [NewsController::class, 'show'])
    ->name('company.news.show');
Route::view('/legal', 'pages.legal')->name('company.legal');

