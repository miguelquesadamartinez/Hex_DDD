# 🚀 Inicio Rápido con Docker

## ⚡ Opción 1: Usando Scripts de Ayuda (Más Fácil)

### Windows (PowerShell):

```powershell
# Setup completo automático
.\docker.ps1 setup

# Ver estado
.\docker.ps1 status
```

### Linux/Mac (Bash):

```bash
# Dar permisos de ejecución
chmod +x docker.sh

# Setup completo automático
./docker.sh setup

# Ver estado
./docker.sh status
```

---

## ⚡ Opción 2: Comandos Manuales (Paso a Paso)

```bash
# 1. Levantar todo el entorno
docker-compose up -d --build

# 2. Instalar dependencias
docker-compose exec app composer install

# 3. Configurar aplicación
docker-compose exec app cp .env.docker .env
docker-compose exec app php artisan key:generate

# 4. Crear base de datos
docker-compose exec app php artisan migrate --seed

# 5. ¡Probar la API!
curl http://localhost:8000/api/users
```

## 🌐 URLs de Acceso

- **API**: http://localhost:8000/api/users
- **phpMyAdmin**: http://localhost:8080
  - Usuario: `laravel`
  - Contraseña: `root_password`

## 🧪 Probar la API Rápidamente

### PowerShell (Windows):

```powershell
# Crear usuario
Invoke-RestMethod -Uri "http://localhost:8000/api/users" `
  -Method Post `
  -ContentType "application/json" `
  -Body '{"name":"Test User","email":"test@example.com"}'

# Listar usuarios
Invoke-RestMethod -Uri "http://localhost:8000/api/users"
```

### Bash/CMD:

```bash
# Crear usuario
curl -X POST http://localhost:8000/api/users \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com"}'

# Listar usuarios
curl http://localhost:8000/api/users
```

## 🛠️ Comandos Útiles

```bash
# Ver logs en tiempo real
docker-compose logs -f app

# Acceder al contenedor
docker-compose exec app bash

# Detener todo
docker-compose down

# Reiniciar desde cero
docker-compose down -v
docker-compose up -d --build
docker-compose exec app composer install
docker-compose exec app cp .env.docker .env
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
```

## 📚 Documentación Completa

- [README.md](README.md) - Documentación completa de la arquitectura
- [DOCKER.md](DOCKER.md) - Guía completa de Docker
- [ARCHITECTURE.md](ARCHITECTURE.md) - Análisis detallado de la arquitectura
- [EXAMPLES.md](EXAMPLES.md) - Más ejemplos de uso de la API

## ❓ Problemas Comunes

### No se conecta a la base de datos

```bash
# Esperar 30 segundos para que MySQL inicie completamente
# Luego verificar:
docker-compose exec mysql mysql -u laravel -proot_password -e "SELECT 1"
```

### Errores de permisos

```bash
docker-compose exec app chmod -R 777 storage bootstrap/cache
```

### Ver qué está fallando

```bash
docker-compose logs app
docker-compose logs mysql
```

---

**¡Ya está todo listo para aprender Arquitectura Hexagonal + DDD!** 🎓
