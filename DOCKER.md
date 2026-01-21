# 🐳 Guía de Docker para Hex_DDD

## 📦 Contenedores Incluidos

Este proyecto incluye una configuración completa de Docker con los siguientes servicios:

| Servicio       | Puerto | Descripción                        |
| -------------- | ------ | ---------------------------------- |
| **nginx**      | 8000   | Servidor web Nginx                 |
| **app**        | 9000   | Aplicación Laravel con PHP 8.2-FPM |
| **mysql**      | 3306   | Base de datos MySQL 8.0            |
| **phpmyadmin** | 8080   | Gestor de base de datos phpMyAdmin |

---

## 🚀 Inicio Rápido

### 1. **Construir y levantar los contenedores**

```bash
docker-compose up -d --build
```

Este comando:

- Construye la imagen de la aplicación
- Descarga las imágenes de MySQL, Nginx y phpMyAdmin
- Levanta todos los servicios en segundo plano

### 2. **Instalar dependencias de Composer**

```bash
docker-compose exec app composer install
```

### 3. **Configurar el entorno**

```bash
# Copiar el archivo de configuración para Docker
docker-compose exec app cp .env.docker .env

# Generar la clave de aplicación
docker-compose exec app php artisan key:generate
```

### 4. **Ejecutar las migraciones**

```bash
docker-compose exec app php artisan migrate
```

### 5. **Cargar datos de ejemplo (opcional)**

```bash
docker-compose exec app php artisan db:seed --class=UserSeeder
```

### 6. **¡Listo! Acceder a los servicios**

- **API**: http://localhost:8000/api/users
- **phpMyAdmin**: http://localhost:8080
  - Usuario: `laravel`
  - Contraseña: `root_password`

---

## 🛠️ Comandos Útiles

### Ver logs de los contenedores

```bash
# Ver todos los logs
docker-compose logs

# Ver logs de un servicio específico
docker-compose logs app
docker-compose logs mysql
docker-compose logs nginx

# Seguir logs en tiempo real
docker-compose logs -f app
```

### Acceder al contenedor de la aplicación

```bash
docker-compose exec app bash
```

Una vez dentro, puedes ejecutar comandos de Artisan:

```bash
php artisan route:list
php artisan tinker
php artisan migrate:fresh --seed
```

### Ejecutar comandos sin entrar al contenedor

```bash
# Ejecutar comandos de Artisan
docker-compose exec app php artisan route:list

# Ejecutar Composer
docker-compose exec app composer update

# Ejecutar tests (cuando los crees)
docker-compose exec app php artisan test
```

### Detener los contenedores

```bash
# Detener sin eliminar contenedores
docker-compose stop

# Detener y eliminar contenedores
docker-compose down

# Detener, eliminar contenedores Y volúmenes (¡cuidado! se pierden los datos)
docker-compose down -v
```

### Reiniciar un servicio

```bash
docker-compose restart app
docker-compose restart mysql
```

### Ver el estado de los contenedores

```bash
docker-compose ps
```

---

## 🗄️ Gestión de la Base de Datos

### Acceder a MySQL desde la terminal

```bash
docker-compose exec mysql mysql -u laravel -p
# Contraseña: root_password
```

### Hacer backup de la base de datos

```bash
docker-compose exec mysql mysqldump -u laravel -proot_password hex_ddd_users > backup.sql
```

### Restaurar backup

```bash
docker-compose exec -T mysql mysql -u laravel -proot_password hex_ddd_users < backup.sql
```

### Usar phpMyAdmin

1. Ir a http://localhost:8080
2. Servidor: `mysql`
3. Usuario: `laravel`
4. Contraseña: `root_password`

---

## 📁 Estructura de Docker

```
Hex_DDD/
├── docker/
│   ├── nginx/
│   │   └── conf.d/
│   │       └── app.conf          # Configuración de Nginx
│   ├── php/
│   │   └── local.ini              # Configuración de PHP
│   └── mysql/
│       └── my.cnf                 # Configuración de MySQL
├── Dockerfile                     # Imagen de la aplicación
├── docker-compose.yml             # Orquestación de contenedores
└── .dockerignore                  # Archivos ignorados por Docker
```

---

## 🔧 Configuración Personalizada

### Cambiar puertos

Edita `docker-compose.yml`:

```yaml
nginx:
  ports:
    - "9000:80" # Cambiar 8000 por el puerto que quieras

phpmyadmin:
  ports:
    - "9090:80" # Cambiar 8080 por el puerto que quieras
```

### Cambiar credenciales de MySQL

Edita `.env.docker` o las variables en `docker-compose.yml`:

```yaml
mysql:
  environment:
    MYSQL_ROOT_PASSWORD: tu_nueva_contraseña
    MYSQL_PASSWORD: tu_nueva_contraseña
    MYSQL_USER: tu_usuario
```

### Ajustar recursos de PHP

Edita `docker/php/local.ini`:

```ini
upload_max_filesize=100M
post_max_size=100M
memory_limit=512M
```

Luego reinicia:

```bash
docker-compose restart app
```

---

## 🧪 Testing en Docker

### Ejecutar tests

```bash
docker-compose exec app php artisan test
```

### Configurar base de datos de testing

Crea `.env.testing` dentro del contenedor:

```bash
docker-compose exec app cp .env .env.testing
```

Edita y cambia:

```env
DB_DATABASE=hex_ddd_users_test
```

---

## 🔍 Solución de Problemas

### Los contenedores no inician

```bash
# Ver errores detallados
docker-compose up

# Reconstruir desde cero
docker-compose down -v
docker-compose up -d --build
```

### Error "Permission denied" en storage

```bash
docker-compose exec app chmod -R 777 storage bootstrap/cache
```

### No se conecta a MySQL

1. Verificar que el contenedor MySQL esté corriendo:

   ```bash
   docker-compose ps mysql
   ```

2. Verificar que `.env` tenga `DB_HOST=mysql`:

   ```bash
   docker-compose exec app cat .env | grep DB_HOST
   ```

3. Esperar a que MySQL termine de inicializar (puede tardar 30-60 segundos)

### Reiniciar todo desde cero

```bash
# Detener y eliminar todo
docker-compose down -v

# Eliminar imágenes
docker rmi hex-ddd-app

# Volver a construir
docker-compose up -d --build

# Reinstalar dependencias
docker-compose exec app composer install

# Configurar y migrar
docker-compose exec app cp .env.docker .env
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
```

---

## 📊 Monitoreo

### Ver uso de recursos

```bash
docker stats
```

### Ver espacio usado

```bash
docker system df
```

### Limpiar recursos no utilizados

```bash
# Limpiar contenedores detenidos, redes, imágenes sin usar
docker system prune

# Limpiar TODO (incluyendo volúmenes)
docker system prune -a --volumes
```

---

## 🎯 Flujo de Desarrollo Típico

```bash
# 1. Levantar servicios
docker-compose up -d

# 2. Hacer cambios en el código (se reflejan automáticamente)
# Los archivos están montados como volúmenes

# 3. Si instalas paquetes nuevos
docker-compose exec app composer require vendor/package

# 4. Si creas migraciones
docker-compose exec app php artisan make:migration create_something_table
docker-compose exec app php artisan migrate

# 5. Ver logs si algo falla
docker-compose logs -f app

# 6. Al terminar
docker-compose stop
```

---

## 🌐 URLs de Acceso Rápido

Una vez que los contenedores estén corriendo:

- **API Base**: http://localhost:8000
- **Crear Usuario**: http://localhost:8000/api/users (POST)
- **Listar Usuarios**: http://localhost:8000/api/users (GET)
- **phpMyAdmin**: http://localhost:8080

---

## 📝 Variables de Entorno

El archivo `.env.docker` está preconfigurado para Docker:

```env
DB_HOST=mysql          # ← Nombre del servicio en docker-compose.yml
DB_PORT=3306
DB_DATABASE=hex_ddd_users
DB_USERNAME=laravel
DB_PASSWORD=root_password
```

**Importante**: El `DB_HOST` debe ser el nombre del servicio de MySQL en Docker, no `127.0.0.1` ni `localhost`.

---

## 🚀 Puesta en Producción

Para producción, considera:

1. **No usar root** en MySQL
2. **Cambiar contraseñas** a valores seguros
3. **Usar docker secrets** para credenciales
4. **Configurar volúmenes persistentes** adecuados
5. **Implementar SSL/TLS** con certificados
6. **Usar docker-compose.prod.yml** separado
7. **Configurar logging** apropiado
8. **Implementar health checks**

---

## ✅ Checklist de Verificación

- [ ] Contenedores corriendo: `docker-compose ps`
- [ ] MySQL aceptando conexiones: `docker-compose exec mysql mysql -u laravel -proot_password -e "SELECT 1"`
- [ ] Migraciones ejecutadas: Verificar en phpMyAdmin que existe tabla `users`
- [ ] API respondiendo: `curl http://localhost:8000/api/users`
- [ ] phpMyAdmin accesible: Abrir http://localhost:8080

---

**¡Todo listo para desarrollar con Docker!** 🐳🚀
