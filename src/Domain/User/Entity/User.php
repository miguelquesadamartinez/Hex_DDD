<?php

declare(strict_types=1);

namespace Domain\User\Entity;

use Domain\User\ValueObject\UserId;
use Domain\User\ValueObject\Email;
use Domain\User\ValueObject\UserName;
use DateTimeImmutable;

/**
 * Entidad Usuario - Representa el concepto central del dominio
 * 
 * En DDD, las entidades tienen identidad única y ciclo de vida.
 * Esta clase es parte del núcleo del dominio y no depende de frameworks.
 */
final class User
{
    private UserId $id;
    private UserName $name;
    private Email $email;
    private DateTimeImmutable $createdAt;
    private ?DateTimeImmutable $updatedAt;

    private function __construct(
        UserId $id,
        UserName $name,
        Email $email,
        DateTimeImmutable $createdAt,
        ?DateTimeImmutable $updatedAt = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    /**
     * Named constructor para crear un nuevo usuario
     */
    public static function create(
        UserId $id,
        UserName $name,
        Email $email
    ): self {
        return new self(
            $id,
            $name,
            $email,
            new DateTimeImmutable(),
            null
        );
    }

    /**
     * Named constructor para reconstruir un usuario desde persistencia
     */
    public static function fromPrimitives(
        string $id,
        string $name,
        string $email,
        string $createdAt,
        ?string $updatedAt = null
    ): self {
        return new self(
            UserId::fromString($id),
            UserName::fromString($name),
            Email::fromString($email),
            new DateTimeImmutable($createdAt),
            $updatedAt ? new DateTimeImmutable($updatedAt) : null
        );
    }

    /**
     * Método para actualizar el nombre del usuario
     */
    public function changeName(UserName $name): void
    {
        $this->name = $name;
        $this->updatedAt = new DateTimeImmutable();
    }

    /**
     * Método para actualizar el email del usuario
     */
    public function changeEmail(Email $email): void
    {
        $this->email = $email;
        $this->updatedAt = new DateTimeImmutable();
    }

    // Getters
    public function id(): UserId
    {
        return $this->id;
    }

    public function name(): UserName
    {
        return $this->name;
    }

    public function email(): Email
    {
        return $this->email;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * Convierte la entidad a un array de valores primitivos
     */
    public function toPrimitives(): array
    {
        return [
            'id' => $this->id->value(),
            'name' => $this->name->value(),
            'email' => $this->email->value(),
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s'),
        ];
    }
}
