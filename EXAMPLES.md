# 📋 Ejemplos de Uso con cURL

## 🐳 Con Docker

Si estás usando Docker, asegúrate de que los contenedores estén corriendo:

```bash
docker-compose ps
```

## Crear un Usuario

```bash
curl -X POST http://localhost:8000/api/users \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Juan Pérez",
    "email": "juan@example.com"
  }'
```

**Con PowerShell (Windows):**

```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/users" `
  -Method Post `
  -ContentType "application/json" `
  -Body '{"name":"Juan Pérez","email":"juan@example.com"}'
```

## Obtener Todos los Usuarios

```bash
curl -X GET http://localhost:8000/api/users
```

## Obtener un Usuario Específico

```bash
curl -X GET http://localhost:8000/api/users/550e8400-e29b-41d4-a716-446655440001
```

## Actualizar un Usuario

```bash
curl -X PUT http://localhost:8000/api/users/550e8400-e29b-41d4-a716-446655440001 \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Juan Alberto Pérez",
    "email": "juan.alberto@example.com"
  }'
```

## Eliminar un Usuario

```bash
curl -X DELETE http://localhost:8000/api/users/550e8400-e29b-41d4-a716-446655440001
```

---

# 🧪 Testing Manual con Postman

Importa esta colección a Postman:

```json
{
  "info": {
    "name": "Hexagonal DDD User Management",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Create User",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n    \"name\": \"Test User\",\n    \"email\": \"test@example.com\"\n}"
        },
        "url": {
          "raw": "http://localhost:8000/api/users",
          "protocol": "http",
          "host": ["localhost"],
          "port": "8000",
          "path": ["api", "users"]
        }
      }
    },
    {
      "name": "Get All Users",
      "request": {
        "method": "GET",
        "url": {
          "raw": "http://localhost:8000/api/users",
          "protocol": "http",
          "host": ["localhost"],
          "port": "8000",
          "path": ["api", "users"]
        }
      }
    }
  ]
}
```
