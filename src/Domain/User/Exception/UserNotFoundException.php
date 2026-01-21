<?php

declare(strict_types=1);

namespace Domain\User\Exception;

use Domain\User\ValueObject\UserId;
use DomainException;

/**
 * Excepción de Dominio - Usuario no encontrado
 * 
 * Las excepciones del dominio expresan situaciones de negocio excepcionales.
 */
final class UserNotFoundException extends DomainException
{
    public static function withId(UserId $id): self
    {
        return new self(
            sprintf('User with ID <%s> not found', $id->value())
        );
    }
}
