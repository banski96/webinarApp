<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebinarController;

Route::get('/', function () {
    return redirect()->route('webinars.index');
});

Route::resource('webinars', WebinarController::class);