<?php

use App\Http\Controllers\Docs\SwaggerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('docs')->group(function () {
    Route::get('/swagger', [SwaggerController::class, 'index'])->name('docs.swagger.ui');
    Route::get('/openapi.yaml', [SwaggerController::class, 'spec'])->name('docs.swagger.spec');
});
