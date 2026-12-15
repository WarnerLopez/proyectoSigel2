
# SIGEL v2

Sistema de Gestión de Préstamos de Equipos de Laboratorio.

## Información del proyecto

- Universidad Técnica Nacional
- Carrera: Ingeniería del Software
- Curso: Programación en Ambiente Web I
- Código: ISW-613
- Proyecto Programado 2
- III Cuatrimestre 2026
- Profesor: Bladimir Arroyo Blanco

## Descripción

SIGEL v2 es una aplicación web desarrollada en Laravel que permite administrar equipos de laboratorio, usuarios, categorías, proveedores, préstamos y devoluciones.

El proyecto corresponde a la migración del Proyecto 1 a una arquitectura MVC, incorporando nuevas funcionalidades y aprovechando las herramientas de seguridad y organización que proporciona Laravel.

## Tecnologías utilizadas

- PHP 8.2
- Laravel 12
- MySQL
- Composer
- Bootstrap 5
- HTML y CSS
- JavaScript
- Git y GitHub
- XAMPP

## Funcionalidades

- Inicio y cierre de sesión.
- Recordar sesión mediante cookies.
- Gestión de usuarios y roles.
- Gestión de categorías.
- Gestión de equipos.
- Gestión de imágenes de equipos.
- Gestión de proveedores.
- Registro y gestión de préstamos.
- Registro de devoluciones.
- Cálculo de días de mora.
- Calendario semanal de disponibilidad.
- Reporte de reservas por usuario.
- Reporte de dispositivos de mayor uso.
- Exportación de reportes en CSV.
- Impresión de reportes.
- Bitácora de auditoría.
- Preferencias de paginación.
- Equipos consultados recientemente.

## Requisitos de instalación

- PHP 8.2 o compatible con Laravel 12.
- Composer.
- MySQL.
- Git.
- Extensiones de PHP requeridas por Laravel.
- Extensión PDO MySQL.

## Instalación

1. Clonar el repositorio:

    git clone https://github.com/WarnerLopez/proyectoSigel2.git

2. Ingresar a la carpeta:

    cd proyectoSigel2

3. Instalar las dependencias:

    composer install

4. Crear el archivo de configuración:

    cp .env.example .env

5. Iniciar MySQL desde XAMPP.

6. Crear una base de datos llamada:

    sigel2_db

7. Configurar el archivo .env:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=sigel2_db
    DB_USERNAME=root
    DB_PASSWORD=

    SESSION_DRIVER=database
    SESSION_LIFETIME=30
    QUEUE_CONNECTION=database

8. Generar la clave de la aplicación:

    php artisan key:generate

9. Ejecutar las migraciones y datos semilla:

    php artisan migrate --seed

10. Limpiar la configuración:

    php artisan optimize:clear

11. Iniciar el servidor:

    php artisan serve

12. Ingresar desde el navegador:

    http://127.0.0.1:8000

## Credenciales de prueba

### Administrador

- Correo: admin@sigel.com
- Contraseña: Admin123

### Operador

- Correo: operador@sigel.com
- Contraseña: Operador123

Estas credenciales corresponden al entorno de prueba local.

## Roles del sistema

### Administrador

Puede gestionar usuarios, categorías, equipos, imágenes y proveedores, además de consultar el calendario y generar reportes.

### Operador

Puede consultar los equipos de su categoría asignada, gestionar préstamos y devoluciones y consultar el calendario de disponibilidad.

## Reglas individuales

### Regla 20: Operador con categoría asignada

El operador debe tener una categoría válida asignada. Solo puede consultar y gestionar préstamos de equipos correspondientes a dicha categoría.

### Regla 24: Cálculo de mora

Al registrar una devolución se compara la fecha actual con la fecha prevista de devolución.

Si la devolución se realiza después de la fecha prevista, se calcula la cantidad de días de mora.

Si se realiza a tiempo, los días de mora corresponden a cero.

## Arquitectura MVC

- app/Models: modelos y relaciones.
- app/Http/Controllers: controladores.
- app/Http/Requests: validaciones.
- app/Http/Middleware: middleware.
- app/Services: servicios y reglas de negocio.
- app/Observers: observadores para auditoría.
- resources/views: vistas Blade.
- routes: rutas de la aplicación.
- database/migrations: estructura de la base de datos.
- database/seeders: datos iniciales.
- public/css: estilos.
- public/js: archivos JavaScript.
- tests: pruebas automatizadas.

## Seguridad

El sistema utiliza los mecanismos de autenticación y autorización de Laravel, protección CSRF, contraseñas cifradas mediante hash, validaciones del servidor, consultas parametrizadas y sesiones almacenadas en la base de datos.

Las imágenes se almacenan de forma privada y se consultan mediante rutas autorizadas.

Las preferencias de paginación se validan mediante una lista blanca de valores permitidos.

## Pruebas

Para revisar las rutas:

    php artisan route:list

Para comprobar las migraciones:

    php artisan migrate:status

Para comprobar las vistas:

    php artisan view:cache

Las pruebas automatizadas deben ejecutarse utilizando una base de datos independiente de la base de desarrollo.

    php artisan test

## Cola de trabajos y tareas programadas

Laravel dispone de los siguientes comandos:

    php artisan queue:work

    php artisan schedule:list

    php artisan schedule:run

La auditoría utiliza observadores de modelos. La implementación adicional de trabajos en cola y tareas programadas específicas del sistema queda pendiente en esta versión.

## Control de versiones

El desarrollo se realizó mediante un repositorio compartido, utilizando ramas individuales e integraciones de los avances de ambos participantes.

Repositorio:

https://github.com/WarnerLopez/proyectoSigel2

## Documentación

Las decisiones de arquitectura, seguridad y funcionamiento se describen en el archivo BITACORA.md.
