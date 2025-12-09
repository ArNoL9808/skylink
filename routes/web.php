<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

use App\Http\Middleware\Auth as AuthMiddleware;
use App\Http\Middleware\Admin as AdminMiddleware;

/* Route::get('/', function () {
    return view('welcome');
}); */

Auth::routes();

Route::middleware(AuthMiddleware::class)->group(function () {
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::prefix('users')->group(function () {
        Route::controller(UserController::class)->group(function () {
            Route::middleware(AdminMiddleware::class)->group(function () {
                Route::get('/index', 'index');
                Route::get('/create', 'create');
                Route::get('/edit/{uuid}', 'edit');
            });
            Route::get('/show/{uuid}', 'show');
        });
    });

});


Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear'); // Limpia cache, rutas, vistas y config
    return response()->json(['status' => 'success', 'message' => 'Cache limpiada correctamente']);
});

Route::get('/cron/new-pays', function () {
    Artisan::call('payments:generate-pending');
    return 'Notificaciones ejecutadas';
});

Route::get('/cron/pending-pays', function () {
    Artisan::call('app:send-notification-pay');
    return 'Notificaciones ejecutadas';
});