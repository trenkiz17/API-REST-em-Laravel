<?php

use App\Http\Controllers\PropriedadeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('propriedades', PropriedadeController::class)
    ->parameters(['propriedades' => 'propriedade'])
    ->missing(fn () => response()->json(['erro' => 'Propriedade não encontrada.'], 404));
