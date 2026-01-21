<?php

declare(strict_types=1);

namespace Domain\User\ValueObject;

use InvalidArgumentException;

/**
 * Value Object Email - Representa el email del usuario
 * 
 * Encapsula la validación del formato de email según las reglas del dominio.
 */
final class Email
{
    private string $value;

    private function __construct(string $value)
    {
        $this->validate($value);
        $this->value = strtolower($value);
    }

    /**
     * Crea un Email a partir de un string
     */
    public static function fromString(string $value): self
    {
        return new self($value);
    }

    /**
     * Valida que el email tenga un formato válido
     */
    private function validate(string $value): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                sprintf('<%s> does not allow the value <%s>.', static::class, $value)
            );
        }
    }

    /**
     * Retorna el valor del Email
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * Compara dos Email
     */
    public function equals(Email $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
