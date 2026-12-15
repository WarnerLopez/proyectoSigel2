
# Bitácora de decisiones de diseño

## SIGEL v2

Universidad Técnica Nacional
Ingeniería del Software
Programación en Ambiente Web I
ISW-613
III Cuatrimestre 2026

## 1. Selección del framework

**Problema:** Migrar el Proyecto 1 a una arquitectura MVC.

**Alternativas:** Utilizar PHP tradicional, CodeIgniter o Laravel.

**Decisión:** Utilizar Laravel 12.

**Motivo:** Permite organizar la programación mediante modelos, controladores, vistas, servicios y herramientas de seguridad.

## 2. Motor de base de datos

**Problema:** Almacenar la información y mantener las relaciones entre las tablas.

**Alternativas:** MySQL, SQLite o PostgreSQL.

**Decisión:** Utilizar MySQL.

**Motivo:** Es compatible con Laravel y permite continuar trabajando con el entorno utilizado en el Proyecto 1.

## 3. Migraciones y datos semilla

**Problema:** Facilitar la instalación del sistema en diferentes computadoras.

**Alternativas:** Crear las tablas manualmente o utilizar migraciones.

**Decisión:** Utilizar migraciones y seeders.

**Motivo:** Permiten reconstruir la base de datos y generar los datos iniciales necesarios.

## 4. Separación de responsabilidades

**Problema:** Evitar que toda la programación se encuentre dentro de un mismo archivo.

**Alternativas:** Concentrar la lógica en los controladores o distribuir las responsabilidades.

**Decisión:** Utilizar modelos, controladores, vistas, servicios y clases de validación.

**Motivo:** Facilita el mantenimiento y permite localizar la programación correspondiente a cada funcionalidad.

## 5. Autenticación y autorización

**Problema:** Evitar el acceso de usuarios no autorizados a las funcionalidades del sistema.

**Alternativas:** Comprobar manualmente los permisos en cada vista o utilizar las herramientas del framework.

**Decisión:** Utilizar autenticación, middleware y Gates de Laravel.

**Motivo:** Permite controlar el acceso desde el servidor según el rol del usuario.

## 6. Validación de formularios

**Problema:** Evitar el registro de información incorrecta o incompleta.

**Alternativas:** Validar únicamente con HTML o realizar validaciones desde el servidor.

**Decisión:** Utilizar Form Requests y validaciones del servidor.

**Motivo:** Los datos deben comprobarse incluso cuando una petición no se realiza directamente desde los formularios.

## 7. Regla individual 20

**Problema:** Evitar que un operador gestione equipos de categorías que no tiene asignadas.

**Alternativas:** Ocultar los equipos en la vista o comprobar los permisos desde el servidor.

**Decisión:** Comprobar la categoría asignada al operador desde los controladores y servicios correspondientes.

**Motivo:** Evita que el operador pueda acceder a equipos no autorizados modificando directamente una dirección o petición.

## 8. Regla individual 24

**Problema:** Calcular los días de atraso al registrar una devolución.

**Alternativas:** Realizar el cálculo en la vista, en el controlador o en un servicio.

**Decisión:** Utilizar MoraService y conectarlo con el servicio de devoluciones.

**Motivo:** Permite centralizar la regla de negocio y reutilizar el cálculo sin duplicar programación.

## 9. Disponibilidad de equipos

**Problema:** Evitar préstamos de equipos que ya se encuentran reservados durante el mismo período.

**Alternativas:** Consultar únicamente el estado del equipo o verificar también los períodos de préstamo.

**Decisión:** Utilizar consultas de disponibilidad, transacciones y bloqueos de registros.

**Motivo:** Permite comprobar los traslapes de fechas y reducir inconsistencias cuando se realizan solicitudes.

## 10. Imágenes y auditoría

**Problema:** Proteger las imágenes de los equipos y registrar los cambios realizados.

**Alternativas:** Almacenar imágenes públicamente y registrar manualmente los cambios, o utilizar almacenamiento privado y observadores.

**Decisión:** Utilizar almacenamiento privado, rutas autorizadas y observadores de modelos.

**Motivo:** Protege los archivos y permite registrar las operaciones de los modelos auditados.

## 11. Cookies y preferencias

**Problema:** Conservar las preferencias del usuario entre diferentes solicitudes.

**Alternativas:** Guardar las preferencias en la base de datos, en sesiones o en cookies.

**Decisión:** Utilizar cookies para recordar la cantidad de registros por página y los equipos recientes.

**Motivo:** Permite conservar preferencias de navegación sin agregar tablas innecesarias. Los valores de paginación se comprueban mediante una lista blanca.

## 12. Módulos adicionales y presentación

**Problema:** Ampliar las funcionalidades del Proyecto 1 y mejorar la presentación del sistema.

**Alternativas:** Mantener únicamente las funcionalidades originales o agregar módulos complementarios.

**Decisión:** Incorporar proveedores, calendario, reportes de reservas y mayor uso, utilizando vistas Blade y Bootstrap.

**Motivo:** Facilita la administración de los equipos, la consulta de disponibilidad y la generación de información para el administrador.

## Alcance de la versión

El sistema incorpora los módulos principales de gestión de equipos y préstamos, ambas reglas individuales, calendario, proveedores, reportes y auditoría mediante observadores.

La implementación adicional de trabajos en cola y tareas programadas específicas queda pendiente.

La comprobación completa de las pruebas automatizadas también queda pendiente.
