<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelCome;


Route::get('/', function () {
    return view('welcome');
});

route::fallback(function () {
    return view('404');
});
