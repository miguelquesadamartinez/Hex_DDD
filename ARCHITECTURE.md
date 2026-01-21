# 🏗️ Arquitectura del Proyecto - Guía Detallada

## 📊 Diagrama de Dependencias

```
┌─────────────────────────────────────────────────────────────────┐
│                                                                 │
│                         DOMINIO (Núcleo)                        │
│                   ✅ No depende de nada                         │
│                                                                 │
│  • Entidades (User)                                             │
│  • Value Objects (Email, UserId, UserName)                      │
│  • Interfaces de Repositorio (UserRepositoryInterface)          │
│  • Excepciones de Dominio                                       │
│                                                                 │
└─────────────────────────────┬───────────────────────────────────┘
                              │
                              │ depende de
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                                                                 │
│                        APLICACIÓN                               │
│                   ✅ Depende solo del Dominio                  │
│                                                                 │
│  • Casos de Uso (CreateUserUseCase, GetUserUseCase, etc.)       │
│  • DTOs de Request/Response                                     │
│  • Orquestación de lógica de aplicación                         │
│                                                                 │
└─────────────────────────────┬───────────────────────────────────┘
                              │
                              │ depende de
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                                                                 │
│                      INFRAESTRUCTURA                            │
│              ⚠️ Depende de Dominio y Aplicación                │
│                                                                 │
│  • Controllers HTTP                                             │
│  • Modelos Eloquent                                             │
│  • Repositorios Concretos (EloquentUserRepository)              │
│  • Configuración de Laravel                                     │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Flujo Completo de Datos

### Ejemplo: Crear un Usuario

```
┌──────────────┐
│   Cliente    │
│  (Postman,   │
│   Browser)   │
└──────┬───────┘
       │
       │ 1. POST /api/users
       │    {"name": "Juan", "email": "juan@example.com"}
       ↓
┌─────────────────────────────────────────────────────────────┐
│                    CAPA DE INFRAESTRUCTURA                  │
│                                                             │
│  ┌──────────────────────────────────────────────────────┐   │
│  │            UserController (HTTP Adapter)             │   │
│  │                                                      │   │
│  │  2. Valida datos HTTP con Laravel Validator          │   │
│  │  3. Crea CreateUserRequest (DTO)                     │   │
│  └──────────────────────┬───────────────────────────────┘   │
│                         │                                   │
└─────────────────────────┼───────────────────────────────────┘
                          │
                          │ 4. Llama al Use Case
                          ↓
┌─────────────────────────────────────────────────────────────┐
│                     CAPA DE APLICACIÓN                      │
│                                                             │
│  ┌──────────────────────────────────────────────────────┐   │
│  │              CreateUserUseCase                       │   │
│  │                                                      │   │
│  │  5. Crea Value Objects (Email, UserName)             │   │
│  │     → Validación automática en constructores         │   │
│  │                                                      │   │
│  │  6. Verifica regla de negocio:                       │   │
│  │     → ¿Email ya existe?                              │   │
│  │                                                      │   │
│  │  7. Crea entidad User del dominio                    │   │
│  │                                                      │   │
│  │  8. Llama a repository->save()                       │   │
│  └──────────────┬───────────────────────────────────────┘   │
│                 │                                           │
└─────────────────┼───────────────────────────────────────────┘
                  │
                  │ Usa la interfaz del dominio
                  ↓
┌─────────────────────────────────────────────────────────────┐
│                       CAPA DE DOMINIO                       │
│                                                             │
│  ┌──────────────────────────────────────────────────────┐   │
│  │          UserRepositoryInterface (Puerto)            │   │
│  │                                                      │   │
│  │  • Define el contrato: save(User $user): void        │   │
│  │  • No sabe CÓMO se implementa                        │   │
│  └──────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌──────────────────────────────────────────────────────┐   │
│  │                   Entidad User                       │   │
│  │                                                      │   │
│  │  • Contiene lógica de negocio                        │   │
│  │  • changeName(), changeEmail()                       │   │
│  │  • Valida invariantes del dominio                    │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                  │
                  │ La infraestructura implementa
                  ↓
┌─────────────────────────────────────────────────────────────┐
│                  CAPA DE INFRAESTRUCTURA                    │
│                                                             │
│  ┌──────────────────────────────────────────────────────┐   │
│  │   EloquentUserRepository (Implementación concreta)   │   │
│  │                                                      │   │
│  │  9. Convierte User a UserModel (Eloquent)            │   │
│  │  10. UserModel::updateOrCreate()                     │   │
│  └──────────────┬───────────────────────────────────────┘   │
│                 │                                           │
└─────────────────┼───────────────────────────────────────────┘
                  │
                  │ 11. INSERT en base de datos
                  ↓
        ┌──────────────────┐
        │   MySQL/MariaDB  │
        │                  │
        │  users table     │
        └──────────────────┘
```

---

## 🎯 Principios SOLID Aplicados

### 1. **S - Single Responsibility Principle**

Cada clase tiene una sola razón para cambiar:

- `User`: Solo cambia si cambian las reglas de negocio del usuario
- `EloquentUserRepository`: Solo cambia si cambia la forma de persistir
- `UserController`: Solo cambia si cambia el formato HTTP

### 2. **O - Open/Closed Principle**

Abierto para extensión, cerrado para modificación:

```php
// Puedes agregar un nuevo repositorio sin modificar el existente
class MongoUserRepository implements UserRepositoryInterface {
    // Nueva implementación
}
```

### 3. **L - Liskov Substitution Principle**

Cualquier implementación de `UserRepositoryInterface` puede reemplazar a otra:

```php
// El caso de uso funciona con cualquier implementación
$useCase = new CreateUserUseCase(new EloquentUserRepository());
$useCase = new CreateUserUseCase(new MongoUserRepository());
$useCase = new CreateUserUseCase(new InMemoryUserRepository()); // Para tests
```

### 4. **I - Interface Segregation Principle**

Interfaces pequeñas y específicas:

```php
// No tenemos una interfaz gigante "Repository"
// Tenemos UserRepositoryInterface específica para User
```

### 5. **D - Dependency Inversion Principle**

Las capas de alto nivel no dependen de las de bajo nivel:

```php
// CreateUserUseCase depende de UserRepositoryInterface (abstracción)
// NO depende de EloquentUserRepository (implementación concreta)
class CreateUserUseCase {
    public function __construct(
        private readonly UserRepositoryInterface $repository // ← Abstracción
    ) {}
}
```

---

## 🧩 Patrones de Diseño Utilizados

### 1. **Repository Pattern**

```php
interface UserRepositoryInterface {
    public function save(User $user): void;
    public function findById(UserId $id): User;
}
```

**Beneficio:** Abstrae la persistencia de datos

### 2. **Dependency Injection**

```php
class CreateUserUseCase {
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}
}
```

**Beneficio:** Facilita testing y desacoplamiento

### 3. **DTO (Data Transfer Object)**

```php
class CreateUserRequest {
    public function __construct(
        public readonly string $name,
        public readonly string $email
    ) {}
}
```

**Beneficio:** Transfiere datos entre capas sin lógica

### 4. **Value Object Pattern**

```php
final class Email {
    private string $value;

    private function __construct(string $value) {
        $this->validate($value);
        $this->value = $value;
    }
}
```

**Beneficio:** Encapsula validación y comportamiento

### 5. **Factory Pattern (Named Constructors)**

```php
class User {
    public static function create(UserId $id, UserName $name, Email $email): self
    public static function fromPrimitives(string $id, string $name, ...): self
}
```

**Beneficio:** Construcción expresiva de objetos

---

## 🔍 Análisis de Cada Archivo

### Domain Layer

#### `User.php` (Entidad)

```php
final class User
{
    private UserId $id;
    private UserName $name;
    private Email $email;

    // ✅ Métodos de negocio
    public function changeName(UserName $name): void
    public function changeEmail(Email $email): void
}
```

**Responsabilidades:**

- Mantener la integridad del usuario
- Encapsular reglas de negocio
- Proveer métodos para cambiar estado

#### `Email.php` (Value Object)

```php
final class Email
{
    private string $value;

    private function __construct(string $value) {
        $this->validate($value); // ← Validación en construcción
        $this->value = strtolower($value);
    }
}
```

**Responsabilidades:**

- Garantizar que el email siempre sea válido
- Inmutabilidad (no hay setters)
- Comparación por valor

#### `UserRepositoryInterface.php` (Puerto)

```php
interface UserRepositoryInterface
{
    public function save(User $user): void;
    public function findById(UserId $id): User;
    // ...
}
```

**Responsabilidades:**

- Definir el contrato de persistencia
- NO implementar (eso es infraestructura)

---

### Application Layer

#### `CreateUserUseCase.php` (Caso de Uso)

```php
final class CreateUserUseCase
{
    public function execute(CreateUserRequest $request): CreateUserResponse
    {
        // 1. Validar (Value Objects)
        $email = Email::fromString($request->email);

        // 2. Reglas de negocio
        if ($this->repository->existsByEmail($email)) {
            throw UserAlreadyExistsException::withEmail($email);
        }

        // 3. Crear entidad
        $user = User::create(UserId::random(), $name, $email);

        // 4. Persistir
        $this->repository->save($user);

        // 5. Responder
        return new CreateUserResponse(...);
    }
}
```

**Responsabilidades:**

- Orquestar la lógica de aplicación
- Coordinar dominio e infraestructura
- Validar reglas de negocio transversales

---

### Infrastructure Layer

#### `EloquentUserRepository.php` (Adaptador)

```php
final class EloquentUserRepository implements UserRepositoryInterface
{
    public function save(User $user): void
    {
        $primitives = $user->toPrimitives();
        UserModel::updateOrCreate(['id' => $primitives['id']], $primitives);
    }

    private function toDomain(UserModel $model): User
    {
        return User::fromPrimitives($model->id, $model->name, ...);
    }
}
```

**Responsabilidades:**

- Traducir entre dominio y base de datos
- Usar Eloquent para persistencia
- Convertir UserModel ↔ User

#### `UserController.php` (Adaptador HTTP)

```php
class UserController
{
    public function create(Request $request): JsonResponse
    {
        // 1. Validar HTTP
        $validated = $request->validate([...]);

        // 2. Crear DTO
        $dto = new CreateUserRequest($validated['name'], ...);

        // 3. Ejecutar caso de uso
        $response = $this->createUserUseCase->execute($dto);

        // 4. Responder HTTP
        return response()->json(['data' => ...], 201);
    }
}
```

**Responsabilidades:**

- Adaptarse al protocolo HTTP
- Validar datos de entrada HTTP
- Traducir respuestas a JSON

---

## 🎓 Preguntas Frecuentes

### ¿Por qué tantas clases para algo simple?

**R:** En aplicaciones pequeñas puede parecer over-engineering, pero en aplicaciones grandes:

- Facilita el mantenimiento
- Permite trabajar en equipo
- Hace el código testeable
- Permite cambios sin romper todo

### ¿Cuándo NO usar esta arquitectura?

**R:**

- Prototipos rápidos
- MVPs con poco tiempo
- CRUDs muy simples
- Proyectos personales pequeños

### ¿Puedo mezclar capas?

**R:** ❌ NO. Las reglas son:

- Dominio: NO depende de nada
- Aplicación: Solo depende de Dominio
- Infraestructura: Depende de todo

### ¿Dónde pongo la validación?

**R:** Depende del tipo:

- **Formato (email válido)**: Value Object
- **Negocio (email único)**: Caso de Uso
- **HTTP (campo requerido)**: Controller

---

## 📚 Glosario

| Término          | Definición                                         |
| ---------------- | -------------------------------------------------- |
| **Agregado**     | Conjunto de entidades tratadas como unidad         |
| **Entidad**      | Objeto con identidad única                         |
| **Value Object** | Objeto inmutable sin identidad                     |
| **Caso de Uso**  | Acción que el sistema puede realizar               |
| **Puerto**       | Interface/contrato                                 |
| **Adaptador**    | Implementación concreta de un puerto               |
| **DTO**          | Data Transfer Object - transporta datos sin lógica |
| **Invariante**   | Regla que siempre debe cumplirse                   |

---

**¡Fin de la guía de arquitectura!** 🚀
