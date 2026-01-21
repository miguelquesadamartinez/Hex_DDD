<?php

declare(strict_types=1);

namespace Application\User\UseCase\GetUser;

use Domain\User\Repository\UserRepositoryInterface;
use Domain\User\ValueObject\UserId;
use Domain\User\Exception\UserNotFoundException;

/**
 * Caso de Uso - Obtener Usuario
 * 
 * Recupera un usuario específico por su ID.
 */
final class GetUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Ejecuta el caso de uso de obtener un usuario
     * 
     * @throws UserNotFoundException si el usuario no existe
     * @throws \InvalidArgumentException si el ID no es válido
     */
    public function execute(GetUserRequest $request): GetUserResponse
    {
        // Crear Value Object UserId (valida el formato UUID)
        $userId = UserId::fromString($request->userId);

        // Buscar el usuario
        $user = $this->userRepository->findById($userId);

        // Retornar respuesta
        return new GetUserResponse(
            $user->id()->value(),
            $user->name()->value(),
            $user->email()->value(),
            $user->createdAt()->format('Y-m-d H:i:s'),
            $user->updatedAt()?->format('Y-m-d H:i:s')
        );
    }
}
