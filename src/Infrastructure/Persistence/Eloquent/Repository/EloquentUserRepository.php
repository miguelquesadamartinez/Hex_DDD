<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Eloquent\Repository;

use Domain\User\Entity\User;
use Domain\User\Repository\UserRepositoryInterface;
use Domain\User\ValueObject\UserId;
use Domain\User\ValueObject\Email;
use Domain\User\Exception\UserNotFoundException;
use Infrastructure\Persistence\Eloquent\Model\UserModel;

/**
 * Adaptador de Persistencia - Implementación con Eloquent
 * 
 * Este adaptador implementa la interfaz del repositorio definida en el dominio,
 * pero usando Eloquent para la persistencia. Esta es la clave de la arquitectura
 * hexagonal: el dominio no conoce los detalles de implementación.
 * 
 * Si en el futuro queremos cambiar de ORM o de base de datos, solo necesitamos
 * crear otro adaptador sin tocar el dominio.
 */
final class EloquentUserRepository implements UserRepositoryInterface
{
    public function save(User $user): void
    {
        $primitives = $user->toPrimitives();
        
        UserModel::updateOrCreate(
            ['id' => $primitives['id']],
            [
                'name' => $primitives['name'],
                'email' => $primitives['email'],
                'created_at' => $primitives['created_at'],
                'updated_at' => $primitives['updated_at'],
            ]
        );
    }

    public function findById(UserId $id): User
    {
        $model = UserModel::find($id->value());

        if (!$model) {
            throw UserNotFoundException::withId($id);
        }

        return $this->toDomain($model);
    }

    public function findByEmail(Email $email): ?User
    {
        $model = UserModel::where('email', $email->value())->first();

        if (!$model) {
            return null;
        }

        return $this->toDomain($model);
    }

    public function findAll(): array
    {
        $models = UserModel::all();

        return $models->map(fn($model) => $this->toDomain($model))->toArray();
    }

    public function delete(UserId $id): void
    {
        UserModel::where('id', $id->value())->delete();
    }

    public function existsByEmail(Email $email): bool
    {
        return UserModel::where('email', $email->value())->exists();
    }

    /**
     * Convierte un modelo Eloquent a una entidad de dominio
     */
    private function toDomain(UserModel $model): User
    {
        return User::fromPrimitives(
            $model->id,
            $model->name,
            $model->email,
            $model->created_at->toDateTimeString(),
            $model->updated_at?->toDateTimeString()
        );
    }
}
