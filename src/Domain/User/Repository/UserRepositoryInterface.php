<?php

declare(strict_types=1);

namespace Domain\User\Repository;

use Domain\User\Entity\User;
use Domain\User\ValueObject\UserId;
use Domain\User\ValueObject\Email;

/**
 * Puerto de Salida (Output Port) - Interfaz del Repositorio de Usuario
 * 
 * Define el contrato que debe cumplir cualquier implementación del repositorio.
 * Esta interfaz pertenece al dominio, pero se implementa en infraestructura.
 * Esto es clave en la arquitectura hexagonal: el dominio define qué necesita,
 * la infraestructura define cómo lo obtiene.
 */
interface UserRepositoryInterface
{
    /**
     * Guarda un usuario (crear o actualizar)
     */
    public function save(User $user): void;

    /**
     * Busca un usuario por su ID
     * 
     * @throws \Domain\User\Exception\UserNotFoundException
     */
    public function findById(UserId $id): User;

    /**
     * Busca un usuario por su email
     * 
     * @return User|null
     */
    public function findByEmail(Email $email): ?User;

    /**
     * Obtiene todos los usuarios
     * 
     * @return User[]
     */
    public function findAll(): array;

    /**
     * Elimina un usuario
     */
    public function delete(UserId $id): void;

    /**
     * Verifica si existe un usuario con el email dado
     */
    public function existsByEmail(Email $email): bool;
}
