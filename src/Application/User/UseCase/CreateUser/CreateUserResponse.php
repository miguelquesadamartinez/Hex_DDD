<?php

declare(strict_types=1);

namespace Application\User\UseCase\CreateUser;

/**
 * Response DTO para el caso de uso de crear usuario
 */
final class CreateUserResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $createdAt
    ) {
    }
}
