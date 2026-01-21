<?php

declare(strict_types=1);

namespace Application\User\UseCase\UpdateUser;

use Domain\User\Repository\UserRepositoryInterface;
use Domain\User\ValueObject\UserId;
use Domain\User\ValueObject\UserName;
use Domain\User\ValueObject\Email;
use Domain\User\Exception\UserNotFoundException;
use Domain\User\Exception\UserAlreadyExistsException;

/**
 * Caso de Uso - Actualizar Usuario
 * 
 * Actualiza los datos de un usuario existente.
 */
final class UpdateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Ejecuta el caso de uso de actualizar un usuario
     * 
     * @throws UserNotFoundException si el usuario no existe
     * @throws UserAlreadyExistsException si el nuevo email ya está en uso
     * @throws \InvalidArgumentException si los datos no son válidos
     */
    public function execute(UpdateUserRequest $request): UpdateUserResponse
    {
        // Buscar el usuario
        $userId = UserId::fromString($request->userId);
        $user = $this->userRepository->findById($userId);

        // Actualizar nombre si se proporciona
        if ($request->name !== null) {
            $name = UserName::fromString($request->name);
            $user->changeName($name);
        }

        // Actualizar email si se proporciona
        if ($request->email !== null) {
            $email = Email::fromString($request->email);
            
            // Verificar que el nuevo email no esté en uso por otro usuario
            if (!$user->email()->equals($email) && $this->userRepository->existsByEmail($email)) {
                throw UserAlreadyExistsException::withEmail($email);
            }
            
            $user->changeEmail($email);
        }

        // Persistir cambios
        $this->userRepository->save($user);

        // Retornar respuesta
        return new UpdateUserResponse(
            $user->id()->value(),
            $user->name()->value(),
            $user->email()->value(),
            $user->updatedAt()?->format('Y-m-d H:i:s') ?? ''
        );
    }
}
