<?php

declare(strict_types=1);

namespace Domain\User\ValueObject;

use InvalidArgumentException;

/**
 * Value Object UserName - Representa el nombre del usuario
 * 
 * Encapsula las reglas de negocio relacionadas con el nombre del usuario.
 */
final class UserName
{
    private const MIN_LENGTH = 2;
    private const MAX_LENGTH = 100;

    private string $value;

    private function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    /**
     * Crea un UserName a partir de un string
     */
    public static function fromString(string $value): self
    {
        return new self($value);
    }

    /**
     * Valida que el nombre cumpla con las reglas de negocio
     */
    private function validate(string $value): void
    {
        $trimmedValue = trim($value);

        if (empty($trimmedValue)) {
            throw new InvalidArgumentException('User name cannot be empty');
        }

        if (strlen($trimmedValue) < self::MIN_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('User name must be at least %d characters long', self::MIN_LENGTH)
            );
        }

        if (strlen($trimmedValue) > self::MAX_LENGTH) {
            throw new InvalidArgumentException(
                sprintf('User name cannot exceed %d characters', self::MAX_LENGTH)
            );
        }
    }

    /**
     * Retorna el valor del UserName
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * Compara dos UserName
     */
    public function equals(UserName $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
