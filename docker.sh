#!/bin/bash

# Script de ayuda para gestión de la aplicación con Docker

set -e

COMPOSE="docker-compose"

# Colores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Funciones auxiliares
info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

# Comando de ayuda
help() {
    echo "🏗️  Sistema de Gestión de Usuarios - Arquitectura Hexagonal + DDD"
    echo ""
    echo "Uso: ./docker.sh [comando]"
    echo ""
    echo "Comandos disponibles:"
    echo "  setup          - Configuración inicial completa"
    echo "  up             - Levantar contenedores"
    echo "  down           - Detener contenedores"
    echo "  restart        - Reiniciar contenedores"
    echo "  logs           - Ver logs de todos los servicios"
    echo "  app-logs       - Ver logs solo de la aplicación"
    echo "  bash           - Acceder al contenedor de la aplicación"
    echo "  mysql          - Acceder a MySQL CLI"
    echo "  migrate        - Ejecutar migraciones"
    echo "  seed           - Ejecutar seeders"
    echo "  fresh          - Reiniciar base de datos con seeders"
    echo "  test           - Ejecutar tests (cuando existan)"
    echo "  composer       - Ejecutar comandos de Composer (ej: ./docker.sh composer install)"
    echo "  artisan        - Ejecutar comandos de Artisan (ej: ./docker.sh artisan route:list)"
    echo "  status         - Ver estado de contenedores"
    echo "  clean          - Limpiar todo y empezar desde cero"
    echo "  help           - Mostrar esta ayuda"
}

# Configuración inicial
setup() {
    info "Iniciando configuración completa..."
    
    info "1. Construyendo y levantando contenedores..."
    $COMPOSE up -d --build
    
    info "2. Esperando que MySQL esté listo..."
    sleep 10
    
    info "3. Instalando dependencias de Composer..."
    $COMPOSE exec app composer install
    
    info "4. Configurando entorno..."
    $COMPOSE exec app cp .env.docker .env
    
    info "5. Generando clave de aplicación..."
    $COMPOSE exec app php artisan key:generate
    
    info "6. Ejecutando migraciones..."
    $COMPOSE exec app php artisan migrate
    
    info "7. Cargando datos de ejemplo..."
    $COMPOSE exec app php artisan db:seed --class=UserSeeder
    
    info "✅ ¡Configuración completa!"
    echo ""
    info "Servicios disponibles:"
    echo "  - API: http://localhost:8000/api/users"
    echo "  - phpMyAdmin: http://localhost:8080"
    echo "    Usuario: laravel"
    echo "    Password: root_password"
}

# Levantar contenedores
up() {
    info "Levantando contenedores..."
    $COMPOSE up -d
    info "✅ Contenedores levantados"
}

# Detener contenedores
down() {
    info "Deteniendo contenedores..."
    $COMPOSE down
    info "✅ Contenedores detenidos"
}

# Reiniciar
restart() {
    info "Reiniciando contenedores..."
    $COMPOSE restart
    info "✅ Contenedores reiniciados"
}

# Ver logs
logs() {
    $COMPOSE logs -f
}

# Ver logs de app
app_logs() {
    $COMPOSE logs -f app
}

# Acceder a bash
bash() {
    $COMPOSE exec app bash
}

# Acceder a MySQL
mysql() {
    $COMPOSE exec mysql mysql -u laravel -proot_password hex_ddd_users
}

# Ejecutar migraciones
migrate() {
    info "Ejecutando migraciones..."
    $COMPOSE exec app php artisan migrate
    info "✅ Migraciones ejecutadas"
}

# Ejecutar seeders
seed() {
    info "Ejecutando seeders..."
    $COMPOSE exec app php artisan db:seed --class=UserSeeder
    info "✅ Seeders ejecutados"
}

# Reiniciar base de datos
fresh() {
    warning "Esto eliminará todos los datos. ¿Continuar? (y/n)"
    read -r response
    if [[ "$response" =~ ^([yY][eE][sS]|[yY])$ ]]; then
        info "Reiniciando base de datos..."
        $COMPOSE exec app php artisan migrate:fresh --seed
        info "✅ Base de datos reiniciada"
    else
        info "Operación cancelada"
    fi
}

# Ejecutar tests
test() {
    info "Ejecutando tests..."
    $COMPOSE exec app php artisan test
}

# Ejecutar Composer
composer() {
    shift
    $COMPOSE exec app composer "$@"
}

# Ejecutar Artisan
artisan() {
    shift
    $COMPOSE exec app php artisan "$@"
}

# Ver estado
status() {
    $COMPOSE ps
}

# Limpiar todo
clean() {
    warning "Esto eliminará TODOS los contenedores, volúmenes y datos. ¿Continuar? (y/n)"
    read -r response
    if [[ "$response" =~ ^([yY][eE][sS]|[yY])$ ]]; then
        info "Limpiando todo..."
        $COMPOSE down -v
        docker rmi hex-ddd-app 2>/dev/null || true
        info "✅ Todo limpio"
    else
        info "Operación cancelada"
    fi
}

# Main
case "$1" in
    setup)
        setup
        ;;
    up)
        up
        ;;
    down)
        down
        ;;
    restart)
        restart
        ;;
    logs)
        logs
        ;;
    app-logs)
        app_logs
        ;;
    bash)
        bash
        ;;
    mysql)
        mysql
        ;;
    migrate)
        migrate
        ;;
    seed)
        seed
        ;;
    fresh)
        fresh
        ;;
    test)
        test
        ;;
    composer)
        composer "$@"
        ;;
    artisan)
        artisan "$@"
        ;;
    status)
        status
        ;;
    clean)
        clean
        ;;
    help|"")
        help
        ;;
    *)
        error "Comando desconocido: $1"
        echo ""
        help
        exit 1
        ;;
esac
