# Miniproyecto 3 JJR

Requiere PHP 8.3 o superior, Composer y la extensión PDO de SQLite.

## Instalación local

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

Configura `MAIL_HOST`, `MAIL_PORT`, `MAIL_SCHEME`, `MAIL_USERNAME`, `MAIL_PASSWORD` y `MAIL_FROM_ADDRESS` en `.env` según el servidor SMTP. La configuración de ejemplo apunta a un SMTP local en `127.0.0.1:1025`. Usa una dirección que puedas consultar para recibir el código de acceso.

```sh
php artisan app:crear-admin
php artisan serve
```

Abre http://127.0.0.1:8000 e ingresa con la cuenta de administrador. Desde el menú puedes crear usuarios, categorías y productos. Para registrar una venta habilita a los usuarios correspondientes como comprador y vendedor en su ficha.

Las bitácoras de acceso se guardan en `storage/logs/auth-AAAA-MM-DD.log`. Ejecuta `php artisan schedule:work` en otra terminal si quieres activar la limpieza programada de los códigos vencidos en tu entorno local.

## Pruebas

```sh
php artisan test
```

## Datos de demostración

Configura `DEMO_SEED_ENABLED=true`, `DEMO_USER_EMAIL` y `DEMO_USER_PASSWORD` en el entorno. En Laravel Cloud, agrega esos valores en las variables del entorno y usa este comando en **Deploy commands**.

```sh
php artisan migrate --seed --force --no-interaction
```

El seeder crea el perfil `demo-mercado` con rol de gerente, dos participantes, tres categorías, seis productos y dos ventas. Usa un correo con acceso al código de inicio de sesión y una contraseña de al menos 12 caracteres que combine letras y números. Volver a ejecutar el comando conserva el perfil y los datos existentes.
