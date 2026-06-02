<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home'); // This tells Laravel to look for resources/views/home.blade.php
});
