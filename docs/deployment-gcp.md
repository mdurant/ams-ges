# Despliegue GCP

## Servicios objetivo

- Cloud Run: aplicación web Laravel.
- Cloud SQL MySQL: base transaccional AMS.
- Secret Manager: `APP_KEY`, credenciales MySQL, SMTP y claves Reverb.
- Artifact Registry: imagen Docker versionada por commit.
- Cloud Storage: adjuntos del AMS cuando `FILESYSTEM_DISK` apunte a un bucket.
- Cloud Logging: logs vía `LOG_CHANNEL=stderr`.

## Variables mínimas

Configurar como secretos o variables de Cloud Run:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://<dominio>`
- `APP_TIMEZONE=America/Santiago`
- `DB_CONNECTION=mysql`
- `DB_HOST=/cloudsql/<project>:<region>:<instance>` o socket equivalente
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `MAIL_MAILER=smtp`
- `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`
- `BROADCAST_CONNECTION=reverb`
- `REVERB_APP_ID`, `REVERB_APP_KEY`, `REVERB_APP_SECRET`

## Release

1. Crear Artifact Registry y Cloud SQL.
2. Configurar secretos en Secret Manager.
3. Ejecutar Cloud Build con `cloudbuild.yaml`.
4. Ejecutar migraciones como job controlado de release:

```bash
php artisan migrate --force
php artisan db:seed --force
```

## Procesos separados

Para producción, ejecutar workers y Reverb como servicios separados de Cloud Run usando la misma imagen:

```bash
php artisan queue:work --tries=3 --timeout=90
php artisan reverb:start --host=0.0.0.0 --port="${PORT:-8080}"
```

Esto evita mezclar tráfico HTTP, colas y WebSockets en el mismo proceso y permite escalar cada parte por demanda.
