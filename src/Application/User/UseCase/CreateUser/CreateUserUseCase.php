<?php

declare(strict_types=1);

namespace Application\User\UseCase\CreateUser;

use Domain\User\Entity\User;
use Domain\User\Exception\UserAlreadyExistsException;
use Domain\User\Repository\UserRepositoryInterface;
use Domain\User\ValueObject\UserId;
use Domain\User\ValueObject\UserName;
use Domain\User\ValueObject\Email;

/**
 * Caso de Uso - Crear Usuario
 * 
 * Los casos de uso orquestan el flujo de la aplicación y coordinan
 * las entidades del dominio. Representan las acciones que un usuario
 * puede realizar en el sistema.
 * 
 * En la arquitectura hexagonal, los casos de uso son Puertos de Entrada.
 */
final class CreateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Ejecuta el caso de uso de crear un usuario
     * 
     * @throws UserAlreadyExistsException si el email ya está registrado
     * @throws \InvalidArgumentException si los datos no son válidos
     */
    public function execute(CreateUserRequest $request): CreateUserResponse
    {
        // Crear Value Objects (validan automáticamente)
        $email = Email::fromString($request->email);
        $name = UserName::fromString($request->name);
        
        // Verificar que el email no exista
        if ($this->userRepository->existsByEmail($email)) {
            throw UserAlreadyExistsException::withEmail($email);
        }

        // Crear la entidad User
        $user = User::create(
            UserId::random(),
            $name,
            $email
        );

        // Persistir el usuario
        $this->userRepository->save($user);

        // Retornar respuesta
        return new CreateUserResponse(
            $user->id()->value(),
            $user->name()->value(),
            $user->email()->value(),
            $user->createdAt()->format('Y-m-d H:i:s')
        );
    }
}
