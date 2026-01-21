<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Sistema de Gestión de Usuarios - Arquitectura Hexagonal + DDD',
        'version' => '1.0.0',
        'endpoints' => [
            'GET /api/users' => 'Listar todos los usuarios',
            'POST /api/users' => 'Crear un nuevo usuario',
            'GET /api/users/{id}' => 'Obtener un usuario específico',
            'PUT /api/users/{id}' => 'Actualizar un usuario',
            'DELETE /api/users/{id}' => 'Eliminar un usuario',
        ],
        'documentation' => [
            'README' => 'Ver README.md',
            'Architecture' => 'Ver ARCHITECTURE.md',
            'Docker' => 'Ver DOCKER.md',
            'Examples' => 'Ver EXAMPLES.md',
        ]
    ]);
});
