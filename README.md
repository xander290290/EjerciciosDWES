# Desarrollo Web en Entorno Servidor (DWES)

Repositorio de ejercicios, prácticas y exámenes del módulo profesional **Desarrollo Web en Entorno Servidor**, cursado en **2.º de DAW** (Desarrollo de Aplicaciones Web), curso **2026/2027**.

**Autor:** Alexander Steven

Este repositorio se usa para mostrar al profesor las entregas de los trabajos realizados durante el curso.

El trabajo se organiza por unidades de trabajo (UT). Cada una contiene un banco de ejercicios cortos, las prácticas de la unidad y, cuando lo hay, el examen o la práctica final. Todo el código está hecho en **PHP** y, desde la UT5, usa una base de datos **PostgreSQL** a la que se accede con **PDO**.

## Tecnologías

- PHP 8.3 o superior (`declare(strict_types=1)`, tipos, clases `readonly`, enums)
- Composer (autocarga PSR-4 y dependencias como `vlucas/phpdotenv`)
- PostgreSQL 18 en Docker con Docker Compose (UT5)
- PDO con consultas preparadas
- PHPUnit (algunos proyectos de la UT3)
- HTML y CSS en las vistas

## Estructura

```
UT1-Arquitectura y fundamentos PHP/
UT2- PHP Avanzado, POO y Composer/
UT3-Peticiones, formularios, validación y archivos/
UT4-Cookies, sesiones, autentificación y autorización/
UT5-Bases de datos, PostgreSQL y PDO/
```

## Unidades de trabajo

### UT1 · Arquitectura y fundamentos de PHP

Primer contacto con el desarrollo en el servidor: cómo se reparte el trabajo entre cliente y servidor, cómo funciona HTTP y la sintaxis básica de PHP.

- **BancoEjercicios**: 34 ejercicios de variables, tipos, operadores, cadenas, condicionales, bucles, arrays, funciones tipadas, `require_once`, fechas (`DateTimeImmutable`) y salida segura de datos recibidos por GET.
- **P1 · Decisiones arquitectónicas**: elegir y justificar arquitecturas web para distintos casos.
- **P2 · HTTP**: colección de peticiones para practicar métodos (GET, POST, PUT, PATCH, DELETE), códigos de estado y cabeceras.
- **P3 · Fundamentos PHP** y **P4 · Arrays, funciones y fechas**: primeras páginas en PHP y un catálogo con los datos separados de la lógica.
- **Examen** (catálogo de videojuegos) y **práctica final** (biblioteca con listado, ficha y estadísticas).

### UT2 · PHP avanzado, POO y Composer

Funciones avanzadas del lenguaje y programación orientada a objetos.

- **BancoEjercicios**: 42 ejercicios de callables, closures y funciones flecha, funciones de array (`array_map`, `array_filter`, `array_reduce`, `usort`…), cadenas multibyte y expresiones regulares, argumentos nombrados, tipos unión y nullable, y clases con propiedades tipadas, promoción de propiedades y validación en el constructor.
- **P1 · Deportes en reparación** y **P2 · Audiovisuales**: aplicaciones sencillas que separan los datos (`src`), las plantillas (`template`) y la entrada (`public`).
- **P3 a P6 · POO**: gestión de préstamos de una biblioteca, herencia en una ludoteca, interfaces en una central de reservas y un sistema de envíos con contratos, excepciones propias y enums.
- **Práctica final**: servicio de alquiler de bicicletas y patinetes con herencia, enums de estado y excepciones, organizado con Composer.

### UT3 · Peticiones, formularios, validación y archivos

Recibir datos del usuario de forma segura y organizar la aplicación por capas.

- **BancoEjercicios**: 40 ejercicios sobre `$_GET` y `$_POST`, validación y saneado, servicios de formulario y repositorios, con pruebas en PHPUnit.
- **P1 · Biblioteca con formularios**: alta y consulta de libros con validación en el servidor.
- **P2 · Subida segura de archivos**: galería de carteles que comprueba el tipo y el tamaño de los archivos y los guarda fuera de `public`.
- **P3 · Inventario deportivo** y **P4 · Catálogo de videojuegos**: proyectos con controladores, modelos y servicios, formularios de alta e imágenes subidas por el usuario.
- **Examen** (catálogo de películas) y **práctica final** (biblioteca con formularios y almacenamiento de archivos).

### UT4 · Cookies, sesiones, autenticación y autorización

Identificar al usuario y controlar lo que puede hacer.

- **biblioteca-aula**: proyecto de clase con registro, inicio y cierre de sesión, contraseñas con `password_hash` y `password_verify`, roles (`ROLE_ADMIN` y `ROLE_USER`), cookies de preferencias, favoritos y páginas reservadas según el rol.

### UT5 · Bases de datos, PostgreSQL y PDO

Persistencia en una base de datos relacional.

- **biblioteca-aula**: la biblioteca de la UT4 migrada a PostgreSQL. Usa una factoría de conexión PDO, repositorios con CRUD y scripts de consola para practicar `query`, `prepare`, `fetch` y `fetchAll`.
- **P1 · Inventario de material del centro**: modelo relacional con claves foráneas, carga inicial con Docker, consultas preparadas con `JOIN`, validación de parámetros (400 y 404) y una ficha reservada al personal técnico (403). Incluye el PDF de repaso `repaso-p1.pdf`.
- **P2 · Archivo de expediciones de Star Wars**: aplicación completa con siete tablas, filtros combinables, CRUD de naves (no se puede borrar una nave que se usa en una expedición: código 23001), alta de expediciones con tripulación dentro de una **transacción** y control de acceso por rol (lector y gestor). Incluye el PDF de repaso `repaso-p2.pdf`.

## Cómo ejecutar un proyecto

Desde la carpeta del proyecto (la que contiene `composer.json` o `public/`):

```bash
composer install                      # si el proyecto usa Composer
php -S 127.0.0.1:8000 -t public       # abre http://127.0.0.1:8000
```

Los proyectos de la UT5 necesitan además arrancar PostgreSQL y tener activadas en `php.ini` las extensiones `pdo_pgsql` (y `mbstring` en la P2):

```bash
docker compose up -d --wait           # crea la base y carga los .sql de database/inicio
docker compose stop                   # al terminar (los datos se conservan)
```

Los archivos `.env` y la carpeta `vendor/` no se suben al repositorio.
