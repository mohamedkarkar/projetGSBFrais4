<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/visiteur/initpwd',[\App\Http\Controllers\VisiteurController::class,'initPasswordAPI']);
Route::post('visiteur/auth' [\App\Http\Controllers\VisiteurController::class,'authAPI']);
