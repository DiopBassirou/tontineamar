<?php

use App\Http\Controllers\MembresController;
use App\Http\Controllers\PaiementsController;
use App\Http\Controllers\TontinesController;
use App\Http\Controllers\ToursController;
use App\Http\Controllers\UtilisateursController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::post('/utilisateurs/login',[UtilisateursController::class,'login']);
Route::get('/utilisateurs/dashbord/{id_user_connecter}/{id_tontine_choisir}',[UtilisateursController::class,'dashbord']);
Route::apiResource('utilisateurs',UtilisateursController::class);
Route::apiResource('tontines',TontinesController::class);
Route::apiResource('membres',MembresController::class);
Route::apiResource('paiements',PaiementsController::class);
Route::apiResource('tours',ToursController::class);
//je recupere tout les tontine ou le user fait partie
Route::get('/tontines/utilisateur/{id_utilisateur}',[TontinesController::class,'tontinesParUtilisateur']);
// je recupere tout les membres d'une tontine
Route::get('/membres/tontine/{id_tontine}',[MembresController::class,'getMembreParTontine']);
Route::get('/tontine/finance/{id_tontine}',[MembresController::class,'suiviFinancement']);
Route::get('/valider/tour/{id_tour}',[ToursController::class,'validerTour']);
