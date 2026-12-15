## Base de datos de Proyecto II

Laravel usa las variables `DB_*` del archivo `.env`. Si no tienes ese archivo, copia `.env.example` como `.env`.

### MySQL local con XAMPP

1. Inicia MySQL desde el panel de XAMPP y crea una base vacía llamada `sigel_db` en phpMyAdmin.
2. Configura estas variables en `.env`. Ajusta el puerto, el usuario o la contraseña si cambiaste los valores de XAMPP.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sigel_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Desde la raíz del proyecto, ejecuta `php artisan config:clear` y luego `php artisan migrate` para crear las tablas locales.

### MySQL remoto

Sustituye los valores de `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env` por los del alojamiento. Si el servidor restringe el acceso externo, habilita tu IP en el panel del proveedor. Mantén la contraseña en `.env`, que está excluido de Git.

Después de cambiar la configuración, ejecuta `php artisan config:clear` y `php artisan migrate:status` para verificar la conexión y consultar el estado de las migraciones sin aplicarlas.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).



##Ya la informacion se fue creando durante el avance del proyecto sin embargo vamos agregar mas detalle 


# SIGEL - Proyecto II

Sistema de Gestión de Préstamos de Equipos de Laboratorio.

## Descripción del proyecto

El proyecto consiste en la migración del sistema SIGEL desarrollado en el Proyecto I a Laravel, utilizando el patrón de arquitectura MVC.

Se mantienen las funcionalidades del proyecto anterior y se incorporan nuevos módulos y funcionalidades solicitadas en el Proyecto II.

## Tecnologías utilizadas

- PHP
- Laravel
- MySQL
- Bootstrap
- Blade
- Composer
- XAMPP
- Git

## Requisitos de instalación

- PHP compatible con la versión de Laravel utilizada.
- Composer.
- XAMPP.
- Git.
- Extensiones de PHP requeridas por Laravel.

## Instalación del proyecto

### 1. Clonar el repositorio

Clonar el repositorio de GitHub y abrir la carpeta del proyecto en Visual Studio Code.

### 2. Instalar las dependencias

Desde la raíz del proyecto ejecutar:

```bash
composer install
```

### 3. Configurar las variables de entorno

Crear una copia del archivo `.env.example` con el nombre `.env`.

En PowerShell ejecutar:

```powershell
Copy-Item .env.example .env
```

Generar la clave de la aplicación:

```bash
php artisan key:generate
```

### 4. Configurar la base de datos local

Iniciar Apache y MySQL desde el panel de control de XAMPP.

Ingresar a phpMyAdmin:

http://localhost/phpmyadmin/

Crear una base de datos con el nombre `db_sigel`, utilizando el cotejamiento `utf8mb4_unicode_ci`.

Modificar los siguientes parámetros del archivo `.env`:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sigel
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
```

Las credenciales de MySQL pueden variar según la configuración de cada equipo.

Limpiar la configuración de Laravel:

```bash
php artisan config:clear
```

### 5. Ejecutar las migraciones y seeders

Ejecutar el siguiente comando para crear las tablas y cargar los datos iniciales del sistema:

```bash
php artisan migrate --seed
```

Para verificar el estado de las migraciones:

```bash
php artisan migrate:status
```

### 6. Ejecutar la aplicación

Desde la terminal ejecutar:

```bash
php artisan serve
```

Ingresar al sistema mediante la siguiente dirección:

http://localhost:8000

## Configuración de dominio virtual (opcional)

El proyecto también puede ejecutarse mediante un dominio virtual local utilizando Apache.

Para esta configuración se utiliza el dominio `sigel.dev`.

### 1. Configurar el archivo hosts

Abrir como administrador el siguiente archivo de Windows:

```text
C:\Windows\System32\drivers\etc\hosts
```

Agregar la siguiente línea:

```text
127.0.0.1 sigel.dev
```

### 2. Configurar Apache

Verificar que el archivo `httpd.conf` tenga habilitados los módulos de reescritura y SSL, así como la configuración de Virtual Hosts.

Abrir el siguiente archivo:

```text
C:\xampp\apache\conf\extra\httpd-vhosts.conf
```

Agregar o actualizar la configuración del dominio:

```apache
<VirtualHost *:80>
    ServerName sigel.dev
    Redirect permanent / https://sigel.dev/
</VirtualHost>

<VirtualHost *:443>
    ServerName sigel.dev
    DocumentRoot "C:/ruta/ISW613-Proyecto-II/public"

    SSLEngine on
    SSLCertificateFile "C:/ruta/certificados/sigel.dev.pem"
    SSLCertificateKeyFile "C:/ruta/certificados/sigel.dev-key.pem"

    <Directory "C:/ruta/ISW613-Proyecto-II/public">
        AllowOverride All
        Require local
    </Directory>
</VirtualHost>
```

Modificar las rutas según la ubicación del proyecto y los certificados en cada equipo.

### 3. Configurar HTTPS

Para generar certificados locales se puede utilizar mkcert.

```bash
mkcert -install
mkcert sigel.dev
```

Utilizar los certificados generados en la configuración del Virtual Host.

En caso de contar con certificados locales del Proyecto I, se pueden reutilizar si siguen siendo válidos para el dominio.

### 4. Actualizar las variables de entorno

Modificar el archivo `.env`:

```env
APP_URL=https://sigel.dev
```

Ejecutar:

```bash
php artisan config:clear
```

Reiniciar Apache desde XAMPP e ingresar a:

https://sigel.dev

Al utilizar Apache no es necesario ejecutar `php artisan serve`.

## Credenciales de prueba

Los usuarios iniciales del sistema se generan mediante los seeders.

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | PENDIENTE | PENDIENTE |
| Operador | PENDIENTE | PENDIENTE |
| Profesor | PENDIENTE | PENDIENTE |

## Funcionalidades

- Inicio y cierre de sesión.
- Recordar sesión.
- Gestión de usuarios.
- Gestión de roles y permisos.
- Gestión de categorías.
- Gestión de equipos.
- Gestión de imágenes de equipos.
- Gestión de proveedores.
- Gestión de préstamos.
- Devolución de equipos.
- Prórrogas de préstamos.
- Calendario de disponibilidad.
- Reporte de dispositivos de mayor uso.
- Reporte de dispositivos reservados por usuario.
- Impresión de reportes.
- Exportación de reportes en formato CSV.
- Bitácora de operaciones.
- Tareas programadas.
- Cola de trabajos.

## Tareas programadas

El sistema cuenta con una tarea programada que realiza la revisión de préstamos vencidos con equipos pendientes de devolución.

La tarea se encuentra configurada en:

```text
routes/console.php
```

Actualmente se ejecuta cada minuto.

Para iniciar el Scheduler ejecutar:

```bash
php artisan schedule:work
```

Para consultar las tareas programadas:

```bash
php artisan schedule:list
```

Para ejecutar manualmente las tareas programadas:

```bash
php artisan schedule:run
```

## Cola de trabajos

La cola de trabajos utiliza la base de datos como medio de almacenamiento.

El Job desarrollado se encuentra en:

```text
app/Jobs/RevisarPrestamosVencidos.php
```

Para iniciar el procesamiento de los trabajos ejecutar:

```bash
php artisan queue:work
```

Para procesar únicamente un trabajo:

```bash
php artisan queue:work --once
```

El resultado de la revisión de préstamos vencidos se registra en:

```text
storage/logs/laravel.log
```

El Job únicamente consulta los préstamos vencidos y registra el resultado. No modifica automáticamente el estado de los préstamos.

## Ejecución completa del sistema

Para ejecutar el sistema mediante Laravel se deben mantener tres terminales independientes.

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
php artisan schedule:work
```

Terminal 3:

```bash
php artisan queue:work
```

Si se utiliza el dominio virtual mediante Apache, únicamente se necesitan las terminales correspondientes al Scheduler y al worker.

## Estructura del proyecto

```text
app/
    Events/
    Http/
        Controllers/
        Middleware/
    Jobs/
    Listeners/
    Models/
    Services/

database/
    migrations/
    seeders/

resources/
    views/

routes/
    web.php
    console.php

storage/
    app/
    logs/
```

El proyecto utiliza el patrón MVC para separar las responsabilidades de los diferentes componentes.

- Modelos: acceso y manejo de los datos.
- Vistas: presentación de la información.
- Controladores: recepción y procesamiento de solicitudes.
- Servicios: reglas de negocio.
- Middleware: controles de acceso.
- Eventos y listeners: registro de operaciones.
- Jobs: procesamiento de trabajos en segundo plano.

## Seguridad

El sistema cuenta con los siguientes mecanismos de seguridad:

- Autenticación mediante sesiones.
- Contraseñas almacenadas mediante hash.
- Protección CSRF.
- Protección contra SQL Injection.
- Escape de contenido mediante Blade.
- Validaciones del lado del servidor.
- Control de acceso mediante roles y permisos.
- Limitación de intentos fallidos de inicio de sesión.
- Validación de usuarios activos.
- Almacenamiento privado de imágenes.
- Eliminación lógica de registros.
- Auditoría de operaciones.

## Consideraciones generales

El proyecto permite utilizar una base de datos local o remota mediante la configuración del archivo `.env`.

Ambas bases de datos son independientes.

El archivo `.env` no forma parte del repositorio debido a que contiene información sensible y configuraciones propias de cada ambiente.

Antes de ejecutar comandos que modifiquen o eliminen tablas, se debe verificar la conexión activa a la base de datos.

La configuración de Apache, el dominio virtual y los certificados HTTPS se realiza de manera local en cada equipo.
