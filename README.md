# Gestión de equipos

Base del proyecto para el reto técnico de Leasein. Utiliza Laravel 12 y PostgreSQL.

## Requisitos

- PHP 8.2 o superior con las extensiones requeridas por Laravel, incluidas `curl`, `mbstring`, `openssl` y `pdo_pgsql`.
- Composer 2 y PostgreSQL en ejecución.
- Node.js y npm para trabajar con los recursos frontend en las siguientes etapas.

## Preparación local

Desde la raíz del repositorio:

1. Instala las dependencias con `composer install`.
2. Copia `.env.example` a `.env` y configura `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` con los datos de tu servidor. En PowerShell puedes usar `Copy-Item .env.example .env`.
3. Crea en PostgreSQL la base de datos indicada en `DB_DATABASE`. Por ejemplo, con `psql` y un usuario con permisos: `CREATE DATABASE leasien_gestion_equipos;`.
4. Ejecuta `php artisan key:generate` y `php artisan migrate`.
5. Ejecuta `php artisan serve` y abre `http://127.0.0.1:8000`.

Para comprobar la conexión y las migraciones, ejecuta `php artisan migrate:status`. Las migraciones iniciales de Laravel deben figurar como ejecutadas. Las pruebas de la plantilla se ejecutan con `php artisan test`.

### PHP de XAMPP en Windows

Si el PHP predeterminado de la terminal no tiene las extensiones necesarias, puedes usar el de XAMPP. Habilita `extension=pdo_pgsql` en `C:\xampp\php\php.ini` y comprueba que `C:\xampp\php` esté al principio de `PATH` en la terminal. Después, verifica que `php -m` incluya `pdo_pgsql` y que `php --version` use esa instalación. Si Composer no está en `PATH`, ejecútalo mediante su archivo `.phar`, por ejemplo `php C:\Users\Angelo\AppData\Roaming\Composer\latest.phar install`.
