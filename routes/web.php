<?php

use App\Http\Controllers\UploadHomeownersController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('upload');
});

Route::post('/upload-names', UploadHomeownersController::class)->name('upload.names');
