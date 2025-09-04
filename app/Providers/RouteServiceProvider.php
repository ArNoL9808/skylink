<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * El namespace que se aplicará a las rutas del controlador.
     *
     * @var string
     */
    protected $namespace = 'App\\Http\\Controllers';

    /**
     * Registra los servicios del proveedor.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        $this->mapApiRoutes();  // Asegúrate de que este método esté llamando a las rutas API
    }

    /**
     * Mapea las rutas de la API para que se registren.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespace)
             ->group(base_path('routes/api.php'));
    }
}