<?php

use App\Http\Controllers\Api\ReadingController;
use Illuminate\Support\Facades\Route;

Route::post('/readings', [ReadingController::class, 'store']);
Route::get('/latest', [ReadingController::class, 'latest']);