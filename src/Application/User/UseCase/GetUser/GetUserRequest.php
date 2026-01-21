<?php

declare(strict_types=1);

namespace Application\User\UseCase\GetUser;

/**
 * Request DTO para el caso de uso de obtener usuario
 */
final class GetUserRequest
{
    public function __construct(
        public readonly string $userId
    ) {
    }
}
