# 🏗️ Sistema de Gestión de Usuarios - Arquitectura Hexagonal + DDD

> 🚀 **¿Quieres empezar rápido con Docker?** Ver [QUICKSTART.md](QUICKSTART.md)

## 📚 Índice

1. [Descripción](#descripción)
2. [¿Qué es la Arquitectura Hexagonal?](#qué-es-la-arquitectura-hexagonal)
3. [¿Qué es DDD?](#qué-es-ddd)
4. [Estructura del Proyecto](#estructura-del-proyecto)
5. [Instalación](#instalación)
6. [Configuración](#configuración)
7. [API Endpoints](#api-endpoints)
8. [Conceptos Clave](#conceptos-clave)
9. [Flujo de una Petición](#flujo-de-una-petición)

---

## 📖 Descripción

Este es un proyecto educativo que implementa un **sistema simple de gestión de usuarios** utilizando:

- ✅ **Arquitectura Hexagonal** (Ports & Adapters)
- ✅ **Domain-Driven Design (DDD)**
- ✅ **Laravel 10** como framework
- ✅ **PHP 8.1+**
- ✅ **Docker** para desarrollo (MySQL + phpMyAdmin incluidos)

El objetivo es demostrar cómo separar las responsabilidades y crear una aplicación mantenible, testeable y desacoplada de frameworks.

---

## 🎯 ¿Qué es la Arquitectura Hexagonal?

La **Arquitectura Hexagonal** (también conocida como **Ports & Adapters**) es un patrón arquitectónico que busca:

### Principios Clave:

1. **Independencia del Framework**: El núcleo de la aplicación no depende de Laravel u otro framework
2. **Separación de Capas**: Cada capa tiene una responsabilidad específica
3. **Inversión de Dependencias**: El dominio define interfaces, la infraestructura las implementa
4. **Testabilidad**: Puedes testear la lógica de negocio sin base de datos o HTTP

### Las Capas:

```
┌─────────────────────────────────────────────────────────────┐
│                     INFRAESTRUCTURA                         │
│  (Adaptadores - Detalles de implementación)                 │
│                                                             │
│  ┌──────────────┐                        ┌────────────────┐ │
│  │ Controladores│◄──────┐      ┌────────►│   Repositorio  │ │
│  │     HTTP     │       │      │         │    Eloquent    │ │
│  └──────────────┘       │      │         └────────────────┘ │
│                         │      │                            │
│  ┌──────────────┐       │      │         ┌────────────────┐ │
│  │     CLI      │       │      │         │   Base de      │ │
│  │   Commands   │       │      │         │     Datos      │ │
│  └──────────────┘       │      │         └────────────────┘ │
└─────────────────────────┼──────┼──────────────────────--────┘
                          │      │
┌─────────────────────────┼──────┼──────────────────-────────┐
│                         │      │                           │
│                    PUERTOS (Interfaces)                    │
│                                                            │
│              ┌─────────────────────────┐                   │
│              │                         │                   │
│         Entrada (Use Cases)      Salida (Repositories)     │
│                                                            │
└─────────────────────────┬──────┬──────────────────────-────┘
                          │      │
┌─────────────────────────┼──────┼──────────────────────────┐
│                         │      │                          │
│                      APLICACIÓN                           │
│            (Casos de Uso - Orquestación)                  │
│                                                           │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │    Crear     │  │   Obtener    │  │  Actualizar  │     │
│  │   Usuario    │  │   Usuario    │  │   Usuario    │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
└─────────────────────────┬──────┬──────────────────────────┘
                          │      │
┌─────────────────────────┼──────┼──────────────────────────┐
│                         │      │                          │
│                       DOMINIO                             │
│        (Lógica de Negocio - El Corazón)                   │
│                                                           │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │  Entidades   │  │    Value     │  │ Excepciones  │     │
│  │    (User)    │  │   Objects    │  │  del Dominio │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
│                                                           │
│  ┌─────────────────────────────────────────────────┐      │
│  │  Interfaces de Repositorio (Puerto de Salida)   │      │
│  └─────────────────────────────────────────────────┘      │
└───────────────────────────────────────────────────────--──┘
```

---

## 🧠 ¿Qué es DDD?

**Domain-Driven Design** es un enfoque de desarrollo de software que pone el **dominio del negocio** en el centro.

### Conceptos Principales en este Proyecto:

| Concepto                | Descripción                                | Ejemplo en el Proyecto                              |
| ----------------------- | ------------------------------------------ | --------------------------------------------------- |
| **Entidad**             | Objeto con identidad única y ciclo de vida | `User` - representa un usuario del sistema          |
| **Value Object**        | Objeto inmutable que se compara por valor  | `Email`, `UserId`, `UserName`                       |
| **Agregado**            | Conjunto de entidades relacionadas         | `User` (en este caso simple, es su propio agregado) |
| **Repositorio**         | Abstracción para persistir agregados       | `UserRepositoryInterface`                           |
| **Caso de Uso**         | Acción específica del sistema              | `CreateUserUseCase`, `GetUserUseCase`               |
| **Servicio de Dominio** | Lógica que no pertenece a una entidad      | (No usado en este ejemplo simple)                   |

---

## 📁 Estructura del Proyecto

```
Hex_DDD/
│
├── src/
│   ├── Domain/                          # ⭐ CAPA DE DOMINIO
│   │   └── User/
│   │       ├── Entity/                  # Entidades del dominio
│   │       │   └── User.php             # Entidad principal: Usuario
│   │       ├── ValueObject/             # Value Objects
│   │       │   ├── UserId.php           # ID único (UUID)
│   │       │   ├── Email.php            # Email validado
│   │       │   └── UserName.php         # Nombre validado
│   │       ├── Repository/              # Puerto de Salida
│   │       │   └── UserRepositoryInterface.php
│   │       └── Exception/               # Excepciones de dominio
│   │           ├── UserNotFoundException.php
│   │           └── UserAlreadyExistsException.php
│   │
│   ├── Application/                     # ⚙️ CAPA DE APLICACIÓN
│   │   └── User/
│   │       └── UseCase/                 # Casos de Uso (Puerto de Entrada)
│   │           ├── CreateUser/
│   │           │   ├── CreateUserUseCase.php
│   │           │   ├── CreateUserRequest.php
│   │           │   └── CreateUserResponse.php
│   │           ├── GetUser/
│   │           │   ├── GetUserUseCase.php
│   │           │   ├── GetUserRequest.php
│   │           │   └── GetUserResponse.php
│   │           ├── UpdateUser/
│   │           │   ├── UpdateUserUseCase.php
│   │           │   ├── UpdateUserRequest.php
│   │           │   └── UpdateUserResponse.php
│   │           ├── DeleteUser/
│   │           │   ├── DeleteUserUseCase.php
│   │           │   └── DeleteUserRequest.php
│   │           └── ListUsers/
│   │               ├── ListUsersUseCase.php
│   │               ├── ListUsersResponse.php
│   │               └── UserListItem.php
│   │
│   └── Infrastructure/                  # 🔌 CAPA DE INFRAESTRUCTURA
│       ├── Http/                        # Adaptador HTTP (Entrada)
│       │   └── Controller/
│       │       └── UserController.php
│       ├── Persistence/                 # Adaptador de Persistencia (Salida)
│       │   └── Eloquent/
│       │       ├── Model/
│       │       │   └── UserModel.php
│       │       └── Repository/
│       │           └── EloquentUserRepository.php
│       └── Providers/
│           └── AppServiceProvider.php   # Configuración de DI
│
├── routes/
│   └── api.php                          # Definición de rutas HTTP
│
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000000_create_users_table.php
│   └── seeders/
│       └── UserSeeder.php
│
├── composer.json                        # Dependencias y autoload
├── .env.example                         # Variables de entorno
└── README.md                            # Este archivo
```

---

## 🚀 Instalación

### Opción 1: Con Docker (Recomendado) 🐳

Esta es la forma más fácil y rápida. Todo se configura automáticamente.

#### Requisitos:

- Docker Desktop instalado
- Docker Compose

#### Pasos:

1. **Levantar los contenedores**

   ```bash
   docker-compose up -d --build
   ```

2. **Instalar dependencias**

   ```bash
   docker-compose exec app composer install
   ```

3. **Configurar el entorno**

   ```bash
   docker-compose exec app cp .env.docker .env
   docker-compose exec app php artisan key:generate
   ```

4. **Ejecutar migraciones**

   ```bash
   docker-compose exec app php artisan migrate
   ```

5. **Cargar datos de ejemplo (opcional)**
   ```bash
   docker-compose exec app php artisan db:seed --class=UserSeeder
   ```

**¡Listo!** Los servicios estarán disponibles en:

- **API**: http://localhost:8000/api/users
- **phpMyAdmin**: http://localhost:8080 (usuario: `laravel`, password: `root_password`)

📖 **Más información**: Ver [DOCKER.md](DOCKER.md) para comandos avanzados y troubleshooting.

---

### Opción 2: Instalación Local (Sin Docker)

#### Requisitos:

- PHP 8.1 o superior
- Composer
- MySQL o MariaDB
- Laravel 10

#### Pasos:

1. **Clonar el repositorio** (o descargar los archivos)

   ```bash
   cd c:\Users\migue\Documents\___CodeS\__Learning\Hex_DDD
   ```

2. **Instalar dependencias**

   ```bash
   composer install
   ```

3. **Configurar el entorno**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar la base de datos** en `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hex_ddd_users
   DB_USERNAME=root
   DB_PASSWORD=tu_password
   ```

5. **Crear la base de datos**

   ```bash
   mysql -u root -p
   CREATE DATABASE hex_ddd_users;
   exit;
   ```

6. **Ejecutar las migraciones**

   ```bash
   php artisan migrate
   ```

7. **Cargar datos de ejemplo (opcional)**

   ```bash
   php artisan db:seed --class=UserSeeder
   ```

8. **Iniciar el servidor**

   ```bash
   php artisan serve
   ```

   La API estará disponible en: `http://localhost:8000`

---

## ⚙️ Configuración

### Registrar el Service Provider

En un proyecto Laravel completo, debes registrar el provider en `config/app.php`:

```php
'providers' => [
    // ...
    Infrastructure\Providers\AppServiceProvider::class,
],
```

### Autoload de PSR-4

El `composer.json` ya configura el autoload. Después de cualquier cambio, ejecuta:

```bash
composer dump-autoload
```

---

## 🌐 API Endpoints

La API RESTful expone los siguientes endpoints:

### 1. **Crear Usuario**

```http
POST /api/users
Content-Type: application/json

{
    "name": "Juan Pérez",
    "email": "juan@example.com"
}
```

**Respuesta exitosa (201):**

```json
{
  "data": {
    "id": "550e8400-e29b-41d4-a716-446655440000",
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "created_at": "2024-01-21 10:30:00"
  }
}
```

---

### 2. **Obtener Usuario**

```http
GET /api/users/{id}
```

**Respuesta exitosa (200):**

```json
{
  "data": {
    "id": "550e8400-e29b-41d4-a716-446655440000",
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "created_at": "2024-01-21 10:30:00",
    "updated_at": null
  }
}
```

---

### 3. **Listar Usuarios**

```http
GET /api/users
```

**Respuesta exitosa (200):**

```json
{
  "data": [
    {
      "id": "550e8400-e29b-41d4-a716-446655440001",
      "name": "Juan Pérez",
      "email": "juan@example.com",
      "created_at": "2024-01-21 10:30:00"
    },
    {
      "id": "550e8400-e29b-41d4-a716-446655440002",
      "name": "María García",
      "email": "maria@example.com",
      "created_at": "2024-01-21 11:00:00"
    }
  ],
  "meta": {
    "total": 2
  }
}
```

---

### 4. **Actualizar Usuario**

```http
PUT /api/users/{id}
Content-Type: application/json

{
    "name": "Juan Alberto Pérez",
    "email": "juan.alberto@example.com"
}
```

**Nota:** Puedes enviar solo `name`, solo `email`, o ambos.

**Respuesta exitosa (200):**

```json
{
  "data": {
    "id": "550e8400-e29b-41d4-a716-446655440000",
    "name": "Juan Alberto Pérez",
    "email": "juan.alberto@example.com",
    "updated_at": "2024-01-21 15:45:00"
  }
}
```

---

### 5. **Eliminar Usuario**

```http
DELETE /api/users/{id}
```

**Respuesta exitosa (204):** Sin contenido

---

### Códigos de Error

| Código | Descripción                              |
| ------ | ---------------------------------------- |
| 400    | Bad Request - Datos de entrada inválidos |
| 404    | Not Found - Usuario no encontrado        |
| 409    | Conflict - El email ya está en uso       |
| 500    | Internal Server Error                    |

---

## 🔑 Conceptos Clave

### 1. **Entidad vs Value Object**

#### Entidad (`User`)

- Tiene identidad única (`UserId`)
- Tiene ciclo de vida
- Se compara por ID
- Es mutable (puede cambiar sus atributos)

```php
$user = User::create($id, $name, $email);
$user->changeName($newName); // ✅ Puede cambiar
```

#### Value Object (`Email`, `UserId`, `UserName`)

- No tiene identidad
- Se compara por valor
- Es inmutable
- Encapsula validación

```php
$email = Email::fromString('test@example.com');
// $email->cambiar('otro@example.com'); // ❌ No existe
// Debes crear un nuevo Value Object
$otroEmail = Email::fromString('otro@example.com');
```

---

### 2. **Repositorio: Puerto vs Adaptador**

#### Puerto (Interface) - En Domain

```php
interface UserRepositoryInterface {
    public function save(User $user): void;
    public function findById(UserId $id): User;
}
```

#### Adaptador (Implementación) - En Infrastructure

```php
class EloquentUserRepository implements UserRepositoryInterface {
    public function save(User $user): void {
        // Implementación con Eloquent
    }
}
```

**¿Por qué esta separación?**

- El dominio solo conoce la interfaz
- Podemos cambiar de ORM sin tocar el dominio
- Fácil de testear con mocks

---

### 3. **Caso de Uso**

Los casos de uso orquestan la lógica de aplicación:

```php
class CreateUserUseCase {
    public function execute(CreateUserRequest $request): CreateUserResponse {
        // 1. Validar datos creando Value Objects
        $email = Email::fromString($request->email);

        // 2. Aplicar reglas de negocio
        if ($this->repository->existsByEmail($email)) {
            throw UserAlreadyExistsException::withEmail($email);
        }

        // 3. Crear entidad
        $user = User::create($id, $name, $email);

        // 4. Persistir
        $this->repository->save($user);

        // 5. Retornar respuesta
        return new CreateUserResponse(...);
    }
}
```

---

## 🔄 Flujo de una Petición

Ejemplo: Crear un usuario

```
1. HTTP Request llega al servidor
   ↓
2. Laravel enruta a UserController::create()
   ↓
3. Controller valida datos HTTP
   ↓
4. Controller crea CreateUserRequest (DTO)
   ↓
5. Controller llama a CreateUserUseCase::execute()
   ↓
6. UseCase valida reglas de negocio
   ↓
7. UseCase crea entidad User
   ↓
8. UseCase llama a UserRepository::save()
   ↓
9. Repository (EloquentUserRepository) traduce a Eloquent
   ↓
10. Eloquent guarda en base de datos
    ↓
11. Repository retorna al UseCase
    ↓
12. UseCase retorna CreateUserResponse al Controller
    ↓
13. Controller convierte a JSON y retorna HTTP Response
```

---

## 🎓 Ventajas de esta Arquitectura

### ✅ Independencia del Framework

- El dominio no conoce Laravel
- Fácil migrar a otro framework

### ✅ Testabilidad

```php
// Test del dominio sin base de datos
$user = User::create($id, $name, $email);
$this->assertEquals('test@example.com', $user->email()->value());
```

### ✅ Mantenibilidad

- Cada capa tiene una responsabilidad clara
- Cambios en UI no afectan la lógica de negocio

### ✅ Flexibilidad

- Cambiar de MySQL a MongoDB: solo cambias el adaptador
- Agregar API GraphQL: solo creas un nuevo adaptador

---

## 🧪 Testing

### Test de Dominio (Unit Test)

```php
public function test_user_email_validation()
{
    $this->expectException(InvalidArgumentException::class);
    Email::fromString('invalid-email');
}
```

### Test de Caso de Uso (Integration Test)

```php
public function test_create_user_use_case()
{
    $repository = new InMemoryUserRepository();
    $useCase = new CreateUserUseCase($repository);

    $response = $useCase->execute(
        new CreateUserRequest('John Doe', 'john@example.com')
    );

    $this->assertNotNull($response->id);
}
```

### Test del Controller (Feature Test)

```php
public function test_create_user_endpoint()
{
    $response = $this->postJson('/api/users', [
        'name' => 'John Doe',
        'email' => 'john@example.com'
    ]);

    $response->assertStatus(201);
}
```

---

## 📖 Recursos para Aprender Más

### Arquitectura Hexagonal

- [Hexagonal Architecture by Alistair Cockburn](https://alistair.cockburn.us/hexagonal-architecture/)
- [Netflix Tech Blog - Hexagonal Architecture](https://netflixtechblog.com/)

### Domain-Driven Design

- **Libro:** "Domain-Driven Design" por Eric Evans
- **Libro:** "Implementing Domain-Driven Design" por Vaughn Vernon
- [DDD Community](https://www.dddcommunity.org/)

### Laravel + DDD

- [Laravel Beyond CRUD](https://laravel-beyond-crud.com/) por Brent Roose

---

## 🤝 Contribuciones

Este es un proyecto educativo. Si encuentras errores o mejoras, ¡siéntete libre de contribuir!

---

## 📝 Notas Finales

### ¿Cuándo usar Arquitectura Hexagonal + DDD?

**✅ Úsalo cuando:**

- El dominio es complejo con muchas reglas de negocio
- El proyecto es a largo plazo
- Necesitas cambiar tecnologías frecuentemente
- Trabajas en equipo grande

**❌ No lo uses cuando:**

- Es un proyecto simple tipo CRUD
- Es un prototipo rápido
- El equipo no está familiarizado con estos conceptos

### Simplificaciones en este Proyecto

Para hacerlo más accesible, se simplificó:

- No hay eventos de dominio
- No hay servicios de dominio complejos
- No hay especificaciones
- No hay CQRS (Command Query Responsibility Segregation)

---

## 📧 Contacto

Si tienes dudas sobre este proyecto educativo, puedes abrir un issue o contactar al autor.

---

**¡Feliz aprendizaje! 🚀**

Recuerda: La arquitectura es una herramienta, no un objetivo. Úsala cuando aporte valor.
