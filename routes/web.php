<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/platform', 'platform')->name('platform');
Route::view('/solutions', 'solutions')->name('solutions');
Route::view('/pricing', 'pricing')->name('pricing');
Route::view('/resources', 'resources')->name('resources');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

Route::prefix('legal')->name('legal.')->group(function () {
    Route::view('/privacy', 'legal.privacy')->name('privacy');
    Route::view('/terms', 'legal.terms')->name('terms');
    Route::view('/cookies', 'legal.cookies')->name('cookies');
    Route::view('/refund', 'legal.refund')->name('refund');
});
