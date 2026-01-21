<?php

declare(strict_types=1);

namespace Application\User\UseCase\DeleteUser;

use Domain\User\Repository\UserRepositoryInterface;
use Domain\User\ValueObject\UserId;
use Domain\User\Exception\UserNotFoundException;

/**
 * Caso de Uso - Eliminar Usuario
 * 
 * Elimina un usuario del sistema.
 */
final class DeleteUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Ejecuta el caso de uso de eliminar un usuario
     * 
     * @throws UserNotFoundException si el usuario no existe
     * @throws \InvalidArgumentException si el ID no es válido
     */
    public function execute(DeleteUserRequest $request): void
    {
        // Crear Value Object UserId
        $userId = UserId::fromString($request->userId);

        // Verificar que el usuario existe (lanzará excepción si no existe)
        $this->userRepository->findById($userId);

        // Eliminar el usuario
        $this->userRepository->delete($userId);
    }
}
