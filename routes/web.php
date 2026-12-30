<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $usuarios = Schema::hasTable('users')
        ? User::orderBy('name')->get(['id', 'name'])
        : collect();

    return view('welcome', compact('usuarios'));
});
