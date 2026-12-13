<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test-language', function () {
    app()->setLocale('fa');

    dd(__('messages.reservations'));
});
