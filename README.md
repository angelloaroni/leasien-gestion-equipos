# Gestión de equipos

Aplicación del reto técnico de Leasein para consultar un inventario, filtrar por cualquiera de sus cinco columnas y validar códigos o fragmentos pegados desde Excel.

Laravel 12 expone la API y guarda el inventario en PostgreSQL. Vue 3 muestra la tabla con PrimeVue DataTable. Vite compila los recursos de la interfaz y Laravel sirve la página principal.

## Enlaces de entrega

- [Repositorio en GitHub](https://github.com/angelloaroni/leasien-gestion-equipos)
- [Aplicación desplegada](https://leasien-gestion-equipos-production.up.railway.app)

## Antes de empezar

| Herramienta | Para qué se usa |
| --- | --- |
| Git | Clonar el repositorio. |
| PHP 8.2–8.x y Composer 2 | Instalar las dependencias y ejecutar Laravel. |
| Node.js 20.19+ en la serie 20, o 22.12+ | Instalar y compilar el frontend con npm. |
| PostgreSQL | Guardar el inventario. El servicio debe estar iniciado. Puedes administrarlo con pgAdmin o `psql`. |

PHP necesita las extensiones habituales de Laravel (`curl`, `dom`, `fileinfo`, `mbstring`, `openssl` y `xml`, entre otras) y `pdo_pgsql` para conectarse a PostgreSQL. Para ejecutar las pruebas también necesitas `pdo_sqlite`.

Si usas XAMPP en Windows, abre `C:\xampp\php\php.ini`, busca `extension=pdo_pgsql` y quita el punto y coma inicial si lo tiene. En PowerShell, selecciona ese PHP para la terminal actual y verifica que el controlador esté habilitado.

```powershell
$env:Path = 'C:\xampp\php;' + $env:Path
php --version
php -m | Select-String '^pdo_pgsql$'
```

El último comando debe mostrar `pdo_pgsql`. Puedes comprobar las demás herramientas con `git --version`, `composer --version`, `node --version` y `npm --version`.

## Primera instalación

### 1. Clona el repositorio e instala Laravel

```sh
git clone https://github.com/angelloaroni/leasien-gestion-equipos.git
cd leasien-gestion-equipos
composer install
```

Si ya clonaste el repositorio, abre una terminal en la carpeta que contiene `artisan` y `composer.json`. `composer install` usa las versiones de `composer.lock` y las instala en `vendor/`.

Si en Windows usas Composer como archivo PHAR y lo tienes en la ruta de usuario habitual, el equivalente es `php "$env:APPDATA\Composer\latest.phar" install`.

### 2. Crea la base de datos

En pgAdmin, abre tu servidor local de PostgreSQL. En **Databases**, revisa si ya existe `leasien_gestion_equipos`. Si falta, elige **Create → Database…** y completa **Database** con ese nombre. En **Owner**, elige el usuario que usarás en Laravel. Para la configuración de ejemplo, ese usuario es `postgres`. Guarda y comprueba que la base aparezca en la lista.

También puedes crearla desde el editor SQL de pgAdmin o desde `psql`. Conéctate primero a una base existente, como `postgres`, con un usuario que tenga permiso para crear bases.

```sql
CREATE DATABASE leasien_gestion_equipos;
```

La base queda vacía. Laravel creará sus tablas en el paso 4.

### 3. Crea y edita `.env`

`.env.example` es la plantilla. `.env` es la configuración local que lee Laravel. Si ya tienes un `.env`, edita ese archivo. Para crearlo por primera vez, usa el comando de tu terminal.

**PowerShell**

```powershell
Copy-Item .env.example .env
```

**Bash**

```bash
cp .env.example .env
```

Abre `.env` en tu editor y ajusta estos campos a tu conexión.

| Campo | Valor de ejemplo | Qué indica |
| --- | --- | --- |
| `DB_CONNECTION` | `pgsql` | El controlador de PostgreSQL. |
| `DB_HOST` | `127.0.0.1` | La dirección de tu servidor local. |
| `DB_PORT` | `5432` | El puerto en el que escucha PostgreSQL. |
| `DB_DATABASE` | `leasien_gestion_equipos` | El nombre de la base que creaste. |
| `DB_USERNAME` | `postgres` | El usuario con permiso para crear tablas en esa base. |
| `DB_PASSWORD` | Vacío en la plantilla | La contraseña de ese usuario. Escríbela en tu `.env` local. |

Git ignora `.env`. Mantén el campo `DB_PASSWORD=` vacío en `.env.example`, que sí se versiona.

### 4. Genera la clave y carga los datos de ejemplo

En la primera instalación, `key:generate` rellena `APP_KEY` en `.env`. Después, `migrate --seed` crea las tablas pendientes y carga el inventario de ejemplo.

```sh
php artisan key:generate
php artisan migrate --seed
```

La salida debe mostrar la migración de `equipos` y la ejecución de `EquipoSeeder`. En una base vacía quedan cuatro equipos ficticios con los códigos `EQ001`, `EQ002`, `EQ003` y `EQ-A12`.

### 5. Compila el frontend y abre la aplicación

```sh
npm ci
npm run build
php artisan serve
```

`npm ci` instala las versiones de `package-lock.json`. Vite genera los archivos de la interfaz en `public/build/` y Laravel los sirve al abrir la aplicación.

Visita [http://127.0.0.1:8000](http://127.0.0.1:8000). Mantén esa terminal abierta mientras uses la aplicación. Para apagar el servidor local, presiona `Ctrl+C`.

## Cómo comprobar que funciona

| Qué probar | Qué debes ver |
| --- | --- |
| Abre [http://127.0.0.1:8000/api/equipos](http://127.0.0.1:8000/api/equipos). | Una lista JSON con los cuatro equipos de ejemplo en una base recién cargada. |
| En la pantalla principal, escribe `EQ` en el filtro **Código**. | Los cuatro equipos coinciden. Si cambias el filtro a `A12`, queda solo `EQ-A12`. |
| Pulsa **Limpiar filtros**. En **Códigos pegados**, escribe `EQ00` y `EQ999` en líneas separadas y pulsa **Filtrar por códigos pegados**. | La tabla muestra `EQ001`, `EQ002` y `EQ003`. La alerta muestra `EQ999`. |

El listado usa `GET /api/equipos`. El botón de códigos pegados consulta `POST /api/validar-equipos` con un cuerpo como `{"codigos":["EQ00","EQ999"]}`. La respuesta clasifica `EQ00` en `encontrados` y `EQ999` en `no_encontrados`. Si se envía un texto suelto en lugar de la lista `codigos`, la API devuelve HTTP `422`.

### Migraciones y pruebas automatizadas

En otra terminal, ejecuta `php artisan migrate:status`. La migración `create_equipos_table` debe figurar como `Ran`.

Para ejecutar las pruebas, usa una terminal sin variables de conexión `DB_*` exportadas. Así PHPUnit puede aplicar la configuración de `phpunit.xml`, que usa SQLite en memoria. En PowerShell puedes listar solo los nombres de esas variables con `Get-ChildItem Env:DB_* | Select-Object -ExpandProperty Name`. Si aparecen, quítalas de esa terminal antes de continuar.

```sh
php artisan config:clear
php artisan test
```

La suite comprueba la página principal y la API, incluidos los códigos exactos, las coincidencias parciales y las entradas inválidas.

## Volver a iniciar el proyecto

Con la base local activa y la interfaz ya compilada, ejecuta `php artisan serve` desde la raíz del repositorio y vuelve a abrir [http://127.0.0.1:8000](http://127.0.0.1:8000). Si cambiaste archivos de la interfaz, vuelve a ejecutar `npm run build` para ver los cambios.

## Si un paso falla

| Mensaje o problema | Qué revisar |
| --- | --- |
| `could not find driver` | Ejecuta `php --ini` para comprobar qué archivo carga el PHP de tu terminal y habilita `pdo_pgsql` en ese archivo. |
| PostgreSQL rechaza la conexión | Comprueba que el servicio esté iniciado y que `DB_HOST` y `DB_PORT` coincidan con tu servidor. |
| `password authentication failed` | Revisa `DB_USERNAME` y `DB_PASSWORD` en `.env`. Usa las credenciales del mismo servidor que abriste en pgAdmin. |
| PowerShell bloquea `npm.ps1` | Ejecuta `npm.cmd ci` y `npm.cmd run build`. |
| Vite indica acceso denegado al cargar `vite.config.js` | Prueba `npm run build -- --configLoader runner`. En PowerShell puedes usar `npm.cmd`. |
| `Vite manifest not found` | Ejecuta `npm ci` y `npm run build` desde la raíz y comprueba que se genere `public/build/manifest.json`. |
