<?php

declare(strict_types=1);

namespace Infrastructure\Http\Controller;

use Application\User\UseCase\CreateUser\CreateUserRequest;
use Application\User\UseCase\CreateUser\CreateUserUseCase;
use Application\User\UseCase\GetUser\GetUserRequest;
use Application\User\UseCase\GetUser\GetUserUseCase;
use Application\User\UseCase\UpdateUser\UpdateUserRequest;
use Application\User\UseCase\UpdateUser\UpdateUserUseCase;
use Application\User\UseCase\DeleteUser\DeleteUserRequest;
use Application\User\UseCase\DeleteUser\DeleteUserUseCase;
use Application\User\UseCase\ListUsers\ListUsersUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Controlador HTTP - Adaptador de Entrada
 * 
 * Este controlador es un adaptador que traduce las peticiones HTTP
 * a llamadas a los casos de uso de la aplicación. Es parte de la
 * capa de infraestructura y NO contiene lógica de negocio.
 * 
 * Su única responsabilidad es:
 * 1. Validar la entrada HTTP
 * 2. Convertir la entrada a DTOs de aplicación
 * 3. Llamar al caso de uso apropiado
 * 4. Convertir la respuesta a formato HTTP
 */
class UserController
{
    public function __construct(
        private readonly CreateUserUseCase $createUserUseCase,
        private readonly GetUserUseCase $getUserUseCase,
        private readonly UpdateUserUseCase $updateUserUseCase,
        private readonly DeleteUserUseCase $deleteUserUseCase,
        private readonly ListUsersUseCase $listUsersUseCase
    ) {
    }

    /**
     * Endpoint: POST /api/users
     * Crea un nuevo usuario
     */
    public function create(Request $request): JsonResponse
    {
        try {
            // Validar entrada HTTP
            $validated = $request->validate([
                'name' => 'required|string|min:2|max:100',
                'email' => 'required|email',
            ]);

            // Crear DTO de aplicación
            $useCaseRequest = new CreateUserRequest(
                $validated['name'],
                $validated['email']
            );

            // Ejecutar caso de uso
            $response = $this->createUserUseCase->execute($useCaseRequest);

            // Retornar respuesta HTTP
            return response()->json([
                'data' => [
                    'id' => $response->id,
                    'name' => $response->name,
                    'email' => $response->email,
                    'created_at' => $response->createdAt,
                ]
            ], Response::HTTP_CREATED);
            
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'Validation Error',
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
            
        } catch (\DomainException $e) {
            return response()->json([
                'error' => 'Domain Error',
                'message' => $e->getMessage()
            ], Response::HTTP_CONFLICT);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Internal Server Error',
                'message' => 'An unexpected error occurred'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Endpoint: GET /api/users/{id}
     * Obtiene un usuario por ID
     */
    public function show(string $id): JsonResponse
    {
        try {
            $useCaseRequest = new GetUserRequest($id);
            $response = $this->getUserUseCase->execute($useCaseRequest);

            return response()->json([
                'data' => [
                    'id' => $response->id,
                    'name' => $response->name,
                    'email' => $response->email,
                    'created_at' => $response->createdAt,
                    'updated_at' => $response->updatedAt,
                ]
            ]);
            
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'Validation Error',
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
            
        } catch (\DomainException $e) {
            return response()->json([
                'error' => 'Not Found',
                'message' => $e->getMessage()
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Endpoint: GET /api/users
     * Lista todos los usuarios
     */
    public function index(): JsonResponse
    {
        try {
            $response = $this->listUsersUseCase->execute();

            return response()->json([
                'data' => array_map(
                    fn($user) => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'created_at' => $user->createdAt,
                    ],
                    $response->users
                ),
                'meta' => [
                    'total' => $response->total
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Internal Server Error',
                'message' => 'An unexpected error occurred'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Endpoint: PUT/PATCH /api/users/{id}
     * Actualiza un usuario existente
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|min:2|max:100',
                'email' => 'sometimes|email',
            ]);

            $useCaseRequest = new UpdateUserRequest(
                $id,
                $validated['name'] ?? null,
                $validated['email'] ?? null
            );

            $response = $this->updateUserUseCase->execute($useCaseRequest);

            return response()->json([
                'data' => [
                    'id' => $response->id,
                    'name' => $response->name,
                    'email' => $response->email,
                    'updated_at' => $response->updatedAt,
                ]
            ]);
            
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'Validation Error',
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
            
        } catch (\DomainException $e) {
            return response()->json([
                'error' => 'Domain Error',
                'message' => $e->getMessage()
            ], Response::HTTP_CONFLICT);
        }
    }

    /**
     * Endpoint: DELETE /api/users/{id}
     * Elimina un usuario
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $useCaseRequest = new DeleteUserRequest($id);
            $this->deleteUserUseCase->execute($useCaseRequest);

            return response()->json(null, Response::HTTP_NO_CONTENT);
            
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'Validation Error',
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
            
        } catch (\DomainException $e) {
            return response()->json([
                'error' => 'Not Found',
                'message' => $e->getMessage()
            ], Response::HTTP_NOT_FOUND);
        }
    }
}
