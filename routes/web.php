<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('company.home');
Route::view('/tentang', 'pages.about')->name('company.about');
Route::view('/layanan', 'pages.services')->name('company.services');
Route::get('/berita', [NewsController::class, 'index'])
    ->name('company.news');

Route::get('/berita/{article:slug}', [NewsController::class, 'show'])
    ->name('company.news.show');
Route::view('/legal', 'pages.legal')->name('company.legal');
