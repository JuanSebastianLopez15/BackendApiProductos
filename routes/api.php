<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoBaseController;



// Publico
Route::post('login',[AuthController::class, 'login']);

//Autenticadas
Route::middleware('auth:api')->group(function () {

    Route::get('me', [AuthController::class, 'me']);
    Route::get('productos', [ProductoBaseController::class, 'index'])->middleware('role:admin,usuario');//muestra los productos
    Route::post('productos', [ProductoBaseController::class, 'store'])->middleware('role:admin');//agrega un producto
    Route::get('productos/{id}', [ProductoBaseController::class,'show'])->middleware('role:admin,usuario');//muestra un producto en especifico
    Route::put('productos/{id}', [ProductoBaseController::class, 'update'])-> middleware('role:admin');//modifica los datos de un producto
    Route::delete('productos/{id}', [ProductoBaseController::class, 'destroy'])-> middleware('role:admin');//elimina un producto en especifico
    Route::get('productos',[ProductoBaseController::class,'index'])-> middleware('role:admin,usuario,operador');//muestra productos-incluye a operador
    Route::get('productos/{id}',[ProductoBaseController::class,'show'])-> middleware('role:admin,usuario,operador');//muestra un producto en especifico, incluye operador
    Route::post('productos',[ProductoBaseController::class,'store'])-> middleware('role:admin,operador');//agrega un producto, incluye el operador
    Route::put('productos',[ProductoBaseController::class,'update'])-> middleware('role:admin,operador');//actualiza un producto, incluye operador
    Route::delete('productos/{id}',[ProductoBaseController::class,'destroy'])-> middleware('role:admin');//borra un producto en especifico

    Route::post('logout', [AuthController::class, 'logout']);//Hace que el token no se pueda usar mas
    Route::post('refresh', [AuthController::class, 'refresh']);//renueva el token

});

