<?php

use App\Http\Controllers\GeminiController;
use Illuminate\Support\Facades\Route;

Route::post('generate', [GeminiController::class, 'generate']);
