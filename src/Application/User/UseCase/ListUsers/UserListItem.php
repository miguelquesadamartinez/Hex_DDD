<?php

declare(strict_types=1);

namespace Application\User\UseCase\ListUsers;

/**
 * DTO para representar un usuario en la lista
 */
final class UserListItem
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $createdAt
    ) {
    }
}
