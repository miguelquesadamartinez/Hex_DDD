# Script de PowerShell para gestión de la aplicación con Docker

param(
    [Parameter(Position=0)]
    [string]$Command = "help",
    
    [Parameter(Position=1, ValueFromRemainingArguments=$true)]
    [string[]]$Arguments
)

$COMPOSE = "docker-compose"

# Funciones auxiliares
function Write-Info {
    param([string]$Message)
    Write-Host "[INFO] $Message" -ForegroundColor Green
}

function Write-Error-Custom {
    param([string]$Message)
    Write-Host "[ERROR] $Message" -ForegroundColor Red
}

function Write-Warning-Custom {
    param([string]$Message)
    Write-Host "[WARNING] $Message" -ForegroundColor Yellow
}

# Comando de ayuda
function Show-Help {
    Write-Host "🏗️  Sistema de Gestión de Usuarios - Arquitectura Hexagonal + DDD" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Uso: .\docker.ps1 [comando]" -ForegroundColor White
    Write-Host ""
    Write-Host "Comandos disponibles:" -ForegroundColor White
    Write-Host "  setup          - Configuración inicial completa"
    Write-Host "  up             - Levantar contenedores"
    Write-Host "  down           - Detener contenedores"
    Write-Host "  restart        - Reiniciar contenedores"
    Write-Host "  logs           - Ver logs de todos los servicios"
    Write-Host "  app-logs       - Ver logs solo de la aplicación"
    Write-Host "  bash           - Acceder al contenedor de la aplicación"
    Write-Host "  mysql          - Acceder a MySQL CLI"
    Write-Host "  migrate        - Ejecutar migraciones"
    Write-Host "  seed           - Ejecutar seeders"
    Write-Host "  fresh          - Reiniciar base de datos con seeders"
    Write-Host "  composer       - Ejecutar comandos de Composer (ej: .\docker.ps1 composer install)"
    Write-Host "  artisan        - Ejecutar comandos de Artisan (ej: .\docker.ps1 artisan route:list)"
    Write-Host "  status         - Ver estado de contenedores"
    Write-Host "  clean          - Limpiar todo y empezar desde cero"
    Write-Host "  help           - Mostrar esta ayuda"
}

# Configuración inicial
function Invoke-Setup {
    Write-Info "Iniciando configuración completa..."
    
    Write-Info "1. Construyendo y levantando contenedores..."
    & $COMPOSE up -d --build
    
    Write-Info "2. Esperando que MySQL esté listo..."
    Start-Sleep -Seconds 10
    
    Write-Info "3. Instalando dependencias de Composer..."
    & $COMPOSE exec app composer install
    
    Write-Info "4. Configurando entorno..."
    & $COMPOSE exec app cp .env.docker .env
    
    Write-Info "5. Generando clave de aplicación..."
    & $COMPOSE exec app php artisan key:generate
    
    Write-Info "6. Ejecutando migraciones..."
    & $COMPOSE exec app php artisan migrate
    
    Write-Info "7. Cargando datos de ejemplo..."
    & $COMPOSE exec app php artisan db:seed --class=UserSeeder
    
    Write-Info "✅ ¡Configuración completa!"
    Write-Host ""
    Write-Info "Servicios disponibles:"
    Write-Host "  - API: http://localhost:8000/api/users"
    Write-Host "  - phpMyAdmin: http://localhost:8080"
    Write-Host "    Usuario: laravel"
    Write-Host "    Password: root_password"
}

# Resto de funciones
function Invoke-Up {
    Write-Info "Levantando contenedores..."
    & $COMPOSE up -d
    Write-Info "✅ Contenedores levantados"
}

function Invoke-Down {
    Write-Info "Deteniendo contenedores..."
    & $COMPOSE down
    Write-Info "✅ Contenedores detenidos"
}

function Invoke-Restart {
    Write-Info "Reiniciando contenedores..."
    & $COMPOSE restart
    Write-Info "✅ Contenedores reiniciados"
}

function Show-Logs {
    & $COMPOSE logs -f
}

function Show-AppLogs {
    & $COMPOSE logs -f app
}

function Invoke-Bash {
    & $COMPOSE exec app bash
}

function Invoke-MySQL {
    & $COMPOSE exec mysql mysql -u laravel -proot_password hex_ddd_users
}

function Invoke-Migrate {
    Write-Info "Ejecutando migraciones..."
    & $COMPOSE exec app php artisan migrate
    Write-Info "✅ Migraciones ejecutadas"
}

function Invoke-Seed {
    Write-Info "Ejecutando seeders..."
    & $COMPOSE exec app php artisan db:seed --class=UserSeeder
    Write-Info "✅ Seeders ejecutados"
}

function Invoke-Fresh {
    Write-Warning-Custom "Esto eliminará todos los datos. ¿Continuar? (y/n)"
    $response = Read-Host
    if ($response -eq 'y' -or $response -eq 'Y') {
        Write-Info "Reiniciando base de datos..."
        & $COMPOSE exec app php artisan migrate:fresh --seed
        Write-Info "✅ Base de datos reiniciada"
    } else {
        Write-Info "Operación cancelada"
    }
}

function Invoke-Composer {
    & $COMPOSE exec app composer $Arguments
}

function Invoke-Artisan {
    & $COMPOSE exec app php artisan $Arguments
}

function Show-Status {
    & $COMPOSE ps
}

function Invoke-Clean {
    Write-Warning-Custom "Esto eliminará TODOS los contenedores, volúmenes y datos. ¿Continuar? (y/n)"
    $response = Read-Host
    if ($response -eq 'y' -or $response -eq 'Y') {
        Write-Info "Limpiando todo..."
        & $COMPOSE down -v
        docker rmi hex-ddd-app 2>$null
        Write-Info "✅ Todo limpio"
    } else {
        Write-Info "Operación cancelada"
    }
}

# Main
switch ($Command.ToLower()) {
    "setup" { Invoke-Setup }
    "up" { Invoke-Up }
    "down" { Invoke-Down }
    "restart" { Invoke-Restart }
    "logs" { Show-Logs }
    "app-logs" { Show-AppLogs }
    "bash" { Invoke-Bash }
    "mysql" { Invoke-MySQL }
    "migrate" { Invoke-Migrate }
    "seed" { Invoke-Seed }
    "fresh" { Invoke-Fresh }
    "composer" { Invoke-Composer }
    "artisan" { Invoke-Artisan }
    "status" { Show-Status }
    "clean" { Invoke-Clean }
    "help" { Show-Help }
    default { 
        Write-Error-Custom "Comando desconocido: $Command"
        Write-Host ""
        Show-Help
        exit 1
    }
}
