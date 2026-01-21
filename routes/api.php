<?php

use Illuminate\Support\Facades\Route;
use Infrastructure\Http\Controller\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí se definen las rutas de la API RESTful para la gestión de usuarios.
| Estas rutas son adaptadores de entrada en la arquitectura hexagonal.
|
*/

Route::prefix('api')->group(function () {
    // Rutas para gestión de usuarios
    Route::controller(UserController::class)->group(function () {
        Route::get('/users', 'index');           // GET    /api/users
        Route::post('/users', 'create');         // POST   /api/users
        Route::get('/users/{id}', 'show');       // GET    /api/users/{id}
        Route::put('/users/{id}', 'update');     // PUT    /api/users/{id}
        Route::patch('/users/{id}', 'update');   // PATCH  /api/users/{id}
        Route::delete('/users/{id}', 'destroy'); // DELETE /api/users/{id}
    });
});
