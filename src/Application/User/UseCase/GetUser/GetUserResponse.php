<?php

declare(strict_types=1);

namespace Application\User\UseCase\GetUser;

/**
 * Response DTO para el caso de uso de obtener usuario
 */
final class GetUserResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $createdAt,
        public readonly ?string $updatedAt
    ) {
    }
}
