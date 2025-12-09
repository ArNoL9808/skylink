<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\ModuleController;
use App\Http\Controllers\API\RoleController;
use App\Http\Controllers\API\UserController;

// Ruta protegida para obtener el usuario autenticado
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');  // Middleware para autenticación por token

// Rutas para los roles
Route::prefix('roles')->group(function () {
    Route::controller(RoleController::class)->group(function () {
        Route::get('/', 'all');  // Se asume que 'all' es un método en el controlador RoleController
    });
});

// Rutas para los usuarios
Route::prefix('users')->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::get('/index', 'index');  // Método 'index' en UserController
        Route::post('/create', 'create');  // Método 'create' en UserController
        Route::get('/edit/{uuid}', 'edit');  // Método 'edit' con parámetro UUID
        Route::post('/update/{uuid}', 'update');  // Método 'update' con parámetro UUID
        Route::delete('/delete/{id}', 'delete');  // Método 'delete' con parámetro UUID
        Route::post('/restore/{uuid}', 'restore');  // Método 'restore' con parámetro UUID
        Route::get('/status_pay/{uuid}', 'statusPay');  // Método 'status_pay' con parámetro UUID
        Route::post('/pay_month', 'payMonth');  // Método 'payMonth' en UserController para registrar el pago del usuario
        Route::get('/send_alet_discord/{subject}/{uuid}', 'sendAletDiscord');  // Método 'create' en UserController
        Route::get('/status_pay_user', 'statusPayUser');  // Método 'status_pay_user' en UserController
        Route::post('/login', 'login');
        
    });
});
Route::get('/test', function () {
    return '¡Todo está funcionando!';
});