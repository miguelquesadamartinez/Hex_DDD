<?php

declare(strict_types=1);

namespace Application\User\UseCase\UpdateUser;

/**
 * Response DTO para el caso de uso de actualizar usuario
 */
final class UpdateUserResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $updatedAt
    ) {
    }
}
