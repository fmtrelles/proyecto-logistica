# Logística Integral Perú – Ambiente de desarrollo con Docker

Sistema web básico para consultar envíos. El ambiente (Apache + PHP 8.4 y MySQL 8.4) se levanta con Docker Compose, **sin instalar Apache, PHP ni MySQL** en la computadora.

## Arquitectura
| Componente | Detalle |
|---|---|
| Web | Imagen personalizada `logistica-web:1.0` (base `php:8.4-apache` + `mysqli`) – contenedor `web-logistica` |
| Base de datos | `mysql:8.4` – contenedor `mysql-logistica`, base `logistica_db`, usuario `developer` |
| Red | `logistica-network` |
| Persistencia | Volumen nombrado `logistica-data` |
| Código fuente | Bind mount `./www` → `/var/www/html` |
| Inicialización | `database/init.sql` (se ejecuta solo con volumen vacío) |

## Requisitos
- Docker Desktop (Windows/Mac) o Docker Engine + plugin Compose (Linux)
- Git
- Puertos libres: 8090 y 3308

## Configuración
```bash
git clone https://github.com/fmtrelles/proyecto-logistica.git
cd proyecto-logistica
cp .env.example .env        # Windows PowerShell: Copy-Item .env.example .env
# Edita .env y define tus contraseñas
```

## Levantar el ambiente
```bash
docker compose up -d --build
```

## Accesos
- Web: http://localhost:8090
- Consulta de envíos: http://localhost:8090/envios.php (JSON: `?format=json`)
- MySQL desde el host: `127.0.0.1:3308` (usuario `developer`)

## Comandos de administración
```bash
docker compose ps                         # estado de servicios
docker compose logs -f                    # logs
docker compose exec mysql mysql -u developer -p logistica_db   # consola MySQL
docker compose exec web bash              # shell del contenedor web
docker compose restart                    # reiniciar
docker compose down                       # elimina contenedores y red, CONSERVA el volumen
docker compose down -v                    # elimina también el volumen (SE PIERDEN LOS DATOS)
```

## Persistencia de datos
- Los datos viven en el volumen `logistica-data`. `docker compose down` los conserva; `docker compose down -v` los borra.
- `init.sql` solo se ejecuta cuando el volumen está vacío. Cambiarlo no modifica una base existente; aplica los cambios posteriores mediante SQL para conservar sus datos.
- El código en `www/` se edita en local y se refleja de inmediato (bind mount).
- `.env` no se sube a GitHub; usa `.env.example` como plantilla.
