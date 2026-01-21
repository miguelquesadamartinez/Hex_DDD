<?php

declare(strict_types=1);

namespace Application\User\UseCase\ListUsers;

/**
 * Response DTO para el caso de uso de listar usuarios
 */
final class ListUsersResponse
{
    /**
     * @param UserListItem[] $users
     */
    public function __construct(
        public readonly array $users,
        public readonly int $total
    ) {
    }
}
