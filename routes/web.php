<?php

use App\Http\Controllers\FraisController;
use App\Http\Controllers\VisiteurController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InteractionController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/connecter', [VisiteurController::class, 'login']);
Route::post('/authentifier', [VisiteurController::class, 'auth']);
Route::get('/deconnecter', [VisiteurController::class, 'logout']);

Route::get('/listerFrais', [FraisController::class, 'listFrais']);
Route::get('/ajouterFrais', [FraisController::class, 'addFrais']);
Route::post('/validerFrais', [FraisController::class, 'validFrais']);

//Mission 9:
Route::get('/interactions', [InteractionController::class, 'index']);
Route::get('/interactions/ajouter/{id}', [InteractionController::class, 'create']);
Route::post('/interactions/valider', [InteractionController::class, 'store']);
Route::get('/interactions/liste', [InteractionController::class, 'liste']);
Route::get('/interactions/modifier/{id1}/{id2}', [InteractionController::class, 'edit']);
Route::post('/interactions/modifier/{id1}/{id2}', [InteractionController::class, 'update']);

Route::get('/interactions/supprimer/{id1}/{id2}', [InteractionController::class, 'destroy']);
