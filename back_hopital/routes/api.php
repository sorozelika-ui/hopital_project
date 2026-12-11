<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HopitalServiceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\HopitalController;

//route d'authentification

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//gestion des etablissemnts sanitaires
Route::apiResource('hopitaux', HopitalController::class);

//gestion des services
Route::apiResource('services', ServiceController::class);

//gestion des services des hopitaux
Route::apiResource('hopital-services', HopitalServiceController::class);
