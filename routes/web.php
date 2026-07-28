<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/paquetes-por-camionero', [OperacionesController::class, 'paquetesPorCamionero']);
Route::get('/usuarios-con-paquetes', [OperacionesController::class, 'usuariosConPaquetes']);
Route::get('/camiones-con-camionero', [OperacionesController::class, 'camionesConCamionero']);
