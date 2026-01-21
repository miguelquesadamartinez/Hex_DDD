<?php

declare(strict_types=1);

namespace Application\User\UseCase\DeleteUser;

/**
 * Request DTO para el caso de uso de eliminar usuario
 */
final class DeleteUserRequest
{
    public function __construct(
        public readonly string $userId
    ) {
    }
}
