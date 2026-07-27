<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/MovieRoute.php';

Route::get('/', function () {
    return view('welcome');
});
