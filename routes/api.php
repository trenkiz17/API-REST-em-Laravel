<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropriedadeController;

Route::apiResource(
    'propriedades',
    PropriedadeController::class
);