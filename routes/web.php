<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebinarController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('webinars', WebinarController::class);
