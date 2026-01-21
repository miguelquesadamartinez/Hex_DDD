<?php

declare(strict_types=1);

namespace Domain\User\Exception;

use Domain\User\ValueObject\Email;
use DomainException;

/**
 * Excepción de Dominio - Usuario ya existe
 */
final class UserAlreadyExistsException extends DomainException
{
    public static function withEmail(Email $email): self
    {
        return new self(
            sprintf('User with email <%s> already exists', $email->value())
        );
    }
}
