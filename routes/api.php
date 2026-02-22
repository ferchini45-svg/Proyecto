<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PeliculaController;

use App\Http\Controllers\AuthClienteController;
use App\Http\Controllers\AuthAdminController;
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    Route::post('/peliculas', [PeliculaController::class,'store']);
    Route::put('/peliculas/{id}', [PeliculaController::class,'update']);
    Route::delete('/peliculas/{id}', [PeliculaController::class,'destroy']);
    Route::patch('/peliculas/{id}/estado', [PeliculaController::class,'cambiarEstado']);

});


Route::post('/admin/login',[AuthAdminController::class,'login']);
Route::post('/forgot-password', [AuthClienteController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthClienteController::class, 'resetPassword']);

Route::post('/login', [AuthClienteController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthClienteController::class, 'logout']);


});
Route::post('/register', [AuthClienteController::class, 'register']);
Route::get('/peliculas',[PeliculaController::class,'index']);
Route::post('/peliculas',[PeliculaController::class,'store']);
Route::get('/peliculas/{id}',[PeliculaController::class,'show']);
Route::put('/peliculas/{id}',[PeliculaController::class,'update']);
Route::delete('/peliculas/{id}',[PeliculaController::class,'destroy']);
Route::patch('/peliculas/toggle/{id}',[PeliculaController::class,'toggle']);