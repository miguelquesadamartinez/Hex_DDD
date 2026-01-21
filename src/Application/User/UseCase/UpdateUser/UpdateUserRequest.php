<?php

declare(strict_types=1);

namespace Application\User\UseCase\UpdateUser;

/**
 * Request DTO para el caso de uso de actualizar usuario
 */
final class UpdateUserRequest
{
    public function __construct(
        public readonly string $userId,
        public readonly ?string $name = null,
        public readonly ?string $email = null
    ) {
    }
}
