<?php

declare(strict_types=1);

namespace Application\User\UseCase\ListUsers;

use Domain\User\Repository\UserRepositoryInterface;

/**
 * Caso de Uso - Listar Usuarios
 * 
 * Obtiene todos los usuarios del sistema.
 */
final class ListUsersUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Ejecuta el caso de uso de listar usuarios
     */
    public function execute(): ListUsersResponse
    {
        // Obtener todos los usuarios
        $users = $this->userRepository->findAll();

        // Convertir entidades a DTOs
        $userItems = array_map(
            fn($user) => new UserListItem(
                $user->id()->value(),
                $user->name()->value(),
                $user->email()->value(),
                $user->createdAt()->format('Y-m-d H:i:s')
            ),
            $users
        );

        return new ListUsersResponse($userItems, count($userItems));
    }
}
