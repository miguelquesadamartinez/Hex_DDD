<?php

declare(strict_types=1);

namespace Domain\User\ValueObject;

use InvalidArgumentException;
use Ramsey\Uuid\Uuid;

/**
 * Value Object UserId - Representa el identificador único del usuario
 * 
 * Los Value Objects son inmutables y se comparan por valor, no por identidad.
 * Encapsulan la lógica de validación del dominio.
 */
final class UserId
{
    private string $value;

    private function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    /**
     * Crea un nuevo UserId a partir de un string
     */
    public static function fromString(string $value): self
    {
        return new self($value);
    }

    /**
     * Genera un nuevo UserId aleatorio
     */
    public static function random(): self
    {
        return new self(Uuid::uuid4()->toString());
    }

    /**
     * Valida que el ID sea un UUID válido
     */
    private function validate(string $value): void
    {
        if (!Uuid::isValid($value)) {
            throw new InvalidArgumentException(
                sprintf('<%s> does not allow the value <%s>.', static::class, $value)
            );
        }
    }

    /**
     * Retorna el valor del UserId
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * Compara dos UserId
     */
    public function equals(UserId $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
