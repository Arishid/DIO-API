<?php

use App\Http\Controllers\HelloWroldController;  
use App\Http\Controllers\BandController;
use Illuminate\Support\Facades\Route;

/*
Route::get('/hello{name}', function ($name) {
    return 'Hello ' . $name;
});

Route::post('/hello2', function () {
    return 'Hello World';
});


Route::get('/hello/{name}', [HelloWroldController::class, 'hello22']);
*/

//Route::get('/bands', [BandController::class, 'getAll']);
Route::get('/bands/{id}', [BandController::class, 'getBandById']);


Route::post('/bands/store', [BandController::class, 'store']);


