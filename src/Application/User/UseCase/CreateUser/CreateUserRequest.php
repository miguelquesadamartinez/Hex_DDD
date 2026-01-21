<?php

declare(strict_types=1);

namespace Application\User\UseCase\CreateUser;

/**
 * Request DTO para el caso de uso de crear usuario
 * 
 * Los DTOs (Data Transfer Objects) transfieren datos entre capas
 * sin lógica de negocio.
 */
final class CreateUserRequest
{
    public function __construct(
        public readonly string $name,
        public readonly string $email
    ) {
    }
}
