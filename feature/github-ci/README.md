# Mercado Seguro · Proyecto Unidad 4

Aplicación Laravel para administrar usuarios, categorías, productos y ventas. El acceso utiliza usuario, contraseña y un código de un solo uso. El panel está en `/dashboard`, el acceso en `/acceso` y la portada pública en `/`.

## Ejecución local

Requiere PHP 8.3 o superior con PDO SQLite y Composer.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan app:crear-admin
php artisan serve
```

Para una instalación local nueva, conserva `MAIL_MAILER=log` para consultar el código de acceso en `storage/logs/laravel.log`. Si ya existe un `.env`, conserva tu configuración local. Abre la URL que indica Artisan.

## Pruebas e integración continua

```sh
php artisan test --do-not-cache-result
```

Para reproducir en una copia de trabajo nueva la preparación de SQLite que hace GitHub Actions:

```sh
cp .env.testing.example .env.testing
touch database/testing.sqlite
php artisan key:generate --env=testing
php artisan migrate --seed --env=testing --force
php artisan test --do-not-cache-result --log-junit resultados.xml
```

El archivo SQLite de preparación permite comprobar migraciones y seeders. PHPUnit utiliza SQLite en memoria para aislar cada prueba. El correo de las pruebas se maneja en memoria o con `Mail::fake()`.

`.github/workflows/laravel.yml` automatiza estos pasos en pushes a `main` y `feature/**`, y en pull requests cuyo destino es `main`. El resultado JUnit se publica como artefacto de la corrida.

## Colaboración

| Rama | Integrante | Trabajo |
| --- | --- | --- |
| `feature/github-ci` | Rodrigo | Repositorio, CI y documentación general |
| `feature/testing` | Judith | Pruebas y datos de prueba |
| `feature/cloud-cd` | Julio | Contenedor, Railway y CD |

Cada integrante trabaja desde su rama y abre un pull request hacia `main`. El equipo revisa el código y espera que **Pruebas Laravel** esté en verde. Integra conservando los commits individuales, de modo que la autoría y el historial sigan visibles.

## Producción

La aplicación se prepara para Railway mediante Docker, PostgreSQL y correo transaccional por HTTPS. Railway puede esperar el resultado de GitHub Actions antes de desplegar `main`. Consulta [la guía de despliegue](docs/despliegue-railway.md) al integrar la rama de Julio.
