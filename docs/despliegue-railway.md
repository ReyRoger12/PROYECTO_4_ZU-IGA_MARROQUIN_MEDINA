# Despliegue y operación en Railway

El servicio web ejecuta Laravel 12 detrás de Apache dentro de un contenedor. PostgreSQL conserva los datos y las sesiones entre despliegues. Railway ejecuta `scripts/migrate.sh` antes del arranque y valida `/up` por HTTP.

## Alta inicial

1. Tras integrar las ramas, crea el proyecto en Railway y añade un servicio desde el repositorio de GitHub. Dale acceso a Railway al repositorio del equipo y elige `main` como rama de despliegue.
2. Añade PostgreSQL. Si el servicio se llama `Postgres`, usa la referencia de la tabla para `DB_URL`. Cambia el nombre de la referencia si lo renombraste.
3. Genera el dominio del servicio web desde **Networking**. El contenedor escucha en el puerto indicado por `PORT`. Usa el mismo puerto al configurar el dominio.
4. Configura las variables en el servicio web. Guarda los valores sensibles en las variables de Railway y usa una clave nueva para producción.
5. Activa **Wait for CI** en los ajustes del servicio conectado a GitHub una vez disponible **Laravel CI**. Mantén activa la integración de GitHub para los pushes de `main`.
6. Tras el primer despliegue exitoso, abre la URL HTTPS. Comprueba `/up` y `/acceso`. Desde una sesión autenticada de Railway CLI y en el servicio web de producción, ejecuta `railway ssh` y después `php artisan app:crear-admin`. Registra un correo que pueda recibir el código y prueba el acceso.

## Variables del servicio web

| Variable | Valor en Railway |
| --- | --- |
| `APP_NAME` | `Mercado Seguro` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | URL pública completa del servicio, con `https://` |
| `APP_KEY` | Valor nuevo obtenido con `php artisan key:generate --show` en una copia local |
| `PORT` | `8080` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | `${{Postgres.DATABASE_URL}}` |
| `SESSION_DRIVER` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |
| `LOG_CHANNEL` | `stderr` |
| `LOG_LEVEL` | `info` |
| `MAIL_MAILER` | `resend` |
| `MAIL_FROM_ADDRESS` | Dirección de un dominio verificado en Resend |
| `MAIL_FROM_NAME` | `Mercado Seguro` |
| `RESEND_API_KEY` | Clave de API de Resend con permiso de envío |

Resend envía los códigos por HTTPS. Railway restringe SMTP en los planes Free, Trial y Hobby. Para el envío general se requiere verificar un dominio de envío en Resend. Las pruebas locales y de CI funcionan sin una clave real.

## Validación y evidencias

- Cloud. Abre el despliegue exitoso, la página pública y la pestaña de variables. Oculta los valores sensibles antes de capturar.
- CD. Usa un merge aprobado en `main` y registra el SHA. Captura la corrida exitosa de GitHub Actions y el despliegue que aparece en Railway vinculado al mismo SHA. Verifica `/up` en la URL pública.
- Recuperación. Revisa el error en las migraciones o el healthcheck antes de reintentar. Para revertir código, usa la opción de rollback de Railway y confirma que el esquema actual siga siendo compatible con la versión anterior.

## Referencias

- [Configuración como código de Railway](https://docs.railway.com/config-as-code/reference)
- [Despliegues automáticos desde GitHub](https://docs.railway.com/deployments/github-autodeploys)
- [PostgreSQL en Railway](https://docs.railway.com/databases/postgresql)
- [Red saliente y correo en Railway](https://docs.railway.com/networking/outbound-networking)
- [Dominios de envío de Resend](https://resend.com/docs/dashboard/domains/introduction)
