<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminWebController;

Route::get('/admin/login',[AdminWebController::class,'loginForm'])->name('admin.login.form');
Route::post('/admin/login',[AdminWebController::class,'login'])->name('admin.login');

Route::middleware('admin.auth')->group(function(){

    Route::get('/admin/dashboard',[AdminWebController::class,'dashboard'])->name('admin.dashboard');

    Route::get('/admin/peliculas',[AdminWebController::class,'peliculas'])->name('peliculas.index');

    Route::get('/admin/peliculas/create',[AdminWebController::class,'create'])->name('peliculas.create');
    Route::post('/admin/peliculas/create',[AdminWebController::class,'store'])->name('peliculas.store');

    Route::get('/admin/peliculas/edit/{id}',[AdminWebController::class,'edit'])->name('peliculas.edit');
    Route::post('/admin/peliculas/edit/{id}',[AdminWebController::class,'update'])->name('peliculas.update');

    Route::get('/admin/peliculas/delete/{id}',[AdminWebController::class,'delete'])->name('peliculas.delete');
    Route::get('/admin/peliculas/toggle/{id}',[AdminWebController::class,'toggle'])->name('peliculas.toggle');


    Route::get('/admin/clientes',[AdminWebController::class,'clientes'])->name('clientes.index');
    Route::post('/admin/clientes',[AdminWebController::class,'guardarCliente'])->name('clientes.store');
    Route::get('/admin/clientes/toggle/{id}',[AdminWebController::class,'toggleCliente'])->name('clientes.toggle');
    Route::get('/admin/clientes/delete/{id}',[AdminWebController::class,'deleteCliente'])->name('clientes.delete');


    Route::get('/admin/usuarios',[AdminWebController::class,'usuarios'])->name('usuarios.index');
    Route::post('/admin/usuarios',[AdminWebController::class,'guardarUsuario'])->name('usuarios.store');
    Route::get('/admin/usuarios/toggle/{id}',[AdminWebController::class,'toggleUsuario'])->name('usuarios.toggle');
    Route::get('/admin/usuarios/delete/{id}',[AdminWebController::class,'deleteUsuario'])->name('usuarios.delete');


    Route::get('/admin/logout',[AdminWebController::class,'logout'])->name('admin.logout');

});
Route::get('/', function () {
    return view('welcome');
});
