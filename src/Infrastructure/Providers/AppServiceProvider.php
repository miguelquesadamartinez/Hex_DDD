<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Domain\User\Repository\UserRepositoryInterface;
use Infrastructure\Persistence\Eloquent\Repository\EloquentUserRepository;
use Application\User\UseCase\CreateUser\CreateUserUseCase;
use Application\User\UseCase\GetUser\GetUserUseCase;
use Application\User\UseCase\UpdateUser\UpdateUserUseCase;
use Application\User\UseCase\DeleteUser\DeleteUserUseCase;
use Application\User\UseCase\ListUsers\ListUsersUseCase;

/**
 * Service Provider para la inyección de dependencias
 * 
 * Este es el lugar donde configuramos el contenedor de dependencias
 * de Laravel, vinculando las interfaces con sus implementaciones concretas.
 * 
 * Aquí es donde se "conectan" las diferentes capas de la arquitectura hexagonal.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Registrar el repositorio
        // Esto hace que cuando se solicite UserRepositoryInterface,
        // Laravel inyecte automáticamente EloquentUserRepository
        $this->app->bind(
            UserRepositoryInterface::class,
            EloquentUserRepository::class
        );

        // Registrar los casos de uso
        $this->app->singleton(CreateUserUseCase::class, function ($app) {
            return new CreateUserUseCase(
                $app->make(UserRepositoryInterface::class)
            );
        });

        $this->app->singleton(GetUserUseCase::class, function ($app) {
            return new GetUserUseCase(
                $app->make(UserRepositoryInterface::class)
            );
        });

        $this->app->singleton(UpdateUserUseCase::class, function ($app) {
            return new UpdateUserUseCase(
                $app->make(UserRepositoryInterface::class)
            );
        });

        $this->app->singleton(DeleteUserUseCase::class, function ($app) {
            return new DeleteUserUseCase(
                $app->make(UserRepositoryInterface::class)
            );
        });

        $this->app->singleton(ListUsersUseCase::class, function ($app) {
            return new ListUsersUseCase(
                $app->make(UserRepositoryInterface::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
