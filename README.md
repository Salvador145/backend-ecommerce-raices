# Backend Ecommerce - Bienes Raices

Backend API para una app de servicios de venta de bienes raices.

Este proyecto expone endpoints para autenticacion y, en el futuro, integrara modulos como propiedades, clientes, asesores, citas y procesos de venta.

## Stack Tecnologico

- Laravel 13
- PostgreSQL
- Swagger (L5-Swagger)

## Requisitos Previos

- PHP 8.3+
- Composer
- PostgreSQL

## Instalacion

1. Clonar el repositorio:

```bash
git clone <URL_DEL_REPOSITORIO>
```

2. Entrar a la carpeta del proyecto:

```bash
cd backend-ecommerce
```

3. Instalar dependencias de PHP:

```bash
composer install
```

## Configuracion del .env

1. Crear el archivo .env basado en .env.example:

```bash
cp .env.example .env
```

2. Generar la clave de la aplicacion:

```bash
php artisan key:generate
```

3. Configurar variables de base de datos en .env (PostgreSQL):

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=backend_ecommerce
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

4. Ejecutar migraciones:

```bash
php artisan migrate
```

## Ejecutar el Proyecto

Iniciar servidor local:

```bash
php artisan serve
```

## Documentacion Swagger

- UI Swagger: /api/docs
- OpenAPI generado por L5-Swagger.

Para regenerar documentacion:

```bash
php artisan l5-swagger:generate
```

## Licencia

Este proyecto se distribuye bajo la licencia MIT.
Consulta el archivo LICENSE para mas detalles.
