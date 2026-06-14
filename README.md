# AMS GES

AMS GES es una plataforma web para el ciclo de vida de un `Asset Management System`: gestión de activos, tickets, órdenes de trabajo, inventario, proveedores, usuarios, roles, verificación por OTP vía email, auditoría y notificaciones en tiempo real.

El proyecto está construido sobre Laravel 13 con una interfaz server-driven usando Blade, Livewire y Tailwind. La arquitectura está preparada para ejecución local con MySQL y para despliegue productivo en GCP usando Cloud Run, Cloud SQL, Secret Manager, Artifact Registry, Cloud Storage y Cloud Logging.

## Stack Técnico

- PHP `^8.3`
- Laravel `^13`
- Livewire `^4`
- Blade + Tailwind CSS `^4`
- Vite `^8`
- MySQL como motor principal
- Spatie Laravel Permission para roles/permisos
- Spatie Activitylog para auditoría de entidades AMS
- Laravel Reverb + Echo para realtime
- Queue database/Redis para email, OTP y notificaciones
- PHPUnit y Laravel Pint para calidad
- Docker + Cloud Build para CI/CD y despliegue GCP

## Arquitectura

La aplicación sigue un monolito modular Laravel. El backend concentra autenticación, autorización, dominio AMS, auditoría, colas y broadcasting; la UI se implementa con componentes Livewire y vistas Blade.

```mermaid
flowchart TD
    usuario[Usuario] --> ui[Blade_Livewire_Tailwind]
    ui --> auth[Auth_Roles_OTP]
    ui --> ams[Modulos_AMS]
    auth --> db[(MySQL)]
    ams --> db
    ams --> audit[Activity_Log]
    ams --> queue[Queue_Workers]
    queue --> mail[Email_OTP]
    ams --> reverb[Laravel_Reverb]
    reverb --> ui
```

## Módulos Incluidos

- Autenticación: login, registro, logout y recuperación de contraseña.
- Verificación de cuenta: OTP de 6 dígitos por email, con hash, expiración, rate limiting e intentos máximos.
- Seguridad: usuarios activos/inactivos, roles, permisos, policies y middleware.
- Administración: panel de usuarios, asignación de roles y reenvío de OTP.
- Activos: catálogo, categoría, ubicación, responsable, estado, criticidad y auditoría.
- Tickets: solicitudes asociadas a activos, prioridad, SLA, asignación, estados y eventos realtime.
- Órdenes de trabajo: mantenimiento correctivo/preventivo, programación, técnico y cierre.
- Inventario: repuestos, stock mínimo, movimientos y vínculo con órdenes.
- Proveedores: contactos, estado y relación con repuestos.
- Auditoría: registro de cambios sobre activos, tickets y órdenes.

## Estructura Relevante

- `app/Livewire`: componentes de UI y flujos de negocio.
- `app/Models`: entidades del dominio AMS y autenticación.
- `app/Policies`: reglas de autorización por módulo.
- `app/Services/OtpService.php`: emisión y validación de OTP.
- `app/Notifications`: mensajes de correo.
- `app/Events`: eventos broadcast/realtime.
- `database/migrations`: estructura de seguridad, usuarios y dominio AMS.
- `database/seeders`: roles, permisos y datos iniciales.
- `resources/views`: layouts y vistas Blade/Livewire.
- `routes/web.php`: rutas web protegidas.
- `routes/channels.php`: autorización de canales realtime.
- `docs/deployment-gcp.md`: guía de despliegue en GCP.

## Requisitos Locales

- PHP 8.3 o superior
- Composer 2
- Node.js 24 o compatible con Vite 8
- MySQL 8 o compatible
- Redis opcional para escalar cache/colas/realtime

## Instalación Local

1. Instalar dependencias PHP y JavaScript:

```bash
composer install
npm install
```

1. Crear archivo de entorno y llave de aplicación:

```bash
cp .env.example .env
php artisan key:generate
```

1. Configurar la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ams_ges
DB_USERNAME=root
DB_PASSWORD=
APP_TIMEZONE=America/Santiago
```

1. Para explorar OTP sin SMTP real, usar logs locales:

```env
MAIL_MAILER=log
QUEUE_CONNECTION=sync
```

Con esta configuración, los códigos OTP quedan en `storage/logs/laravel.log`.

1. Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

1. Levantar la aplicación:

```bash
composer run dev
```

Esto inicia servidor Laravel, worker de cola, logs con Pail y Vite. La aplicación queda disponible normalmente en `http://127.0.0.1:8000`.

## Usuario Inicial

El seeder crea un usuario administrador para exploración local:

```text
Email: admin@ams-ges.local
Password: password
Rol: super-admin
```

Esta credencial es solo para desarrollo local. En producción debe reemplazarse inmediatamente.

## Realtime Local

El proyecto usa Laravel Reverb, Laravel Echo y canales privados para emitir cambios operativos. Actualmente el flujo local más directo es actualizar un ticket: el backend dispara `TicketUpdated`, Reverb lo publica en el canal privado `ams.tickets` y el navegador muestra un toast con el folio y estado actualizado.

### Configuración Requerida

Verificar que `.env` tenga estas variables:

```env
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=ams-ges
REVERB_APP_KEY=local-reverb-key
REVERB_APP_SECRET=local-reverb-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

Después de cambiar variables `VITE_*`, reiniciar Vite para que el navegador reciba la configuración nueva.

### Terminales Necesarias

1. Aplicación Laravel, worker, logs y Vite:

```bash
composer run dev
```

1. Servidor WebSocket Reverb:

```bash
php artisan reverb:start
```

Si prefieres ejecutar procesos por separado, usa estas terminales:

```bash
php artisan serve
php artisan queue:work --tries=3
php artisan pail
npm run dev
php artisan reverb:start
```

### Ejercicio Para Ver Notificaciones En Tiempo Real

1. Preparar datos locales:

```bash
php artisan migrate --seed
```

1. Abrir `http://127.0.0.1:8000/login` en el navegador.

1. Iniciar sesión con el usuario local:

```text
Email: admin@ams-ges.local
Password: password
```

1. Entrar a `/ams/tickets`.

1. Abrir una segunda pestaña o ventana del navegador con la misma sesión en `/dashboard` o `/ams/tickets`.

1. En la primera pestaña, editar un ticket y cambiar algún dato visible, por ejemplo:

- Estado: de `triage` a `in_progress`.
- Prioridad: de `high` a `critical`.
- Asignado a: seleccionar un usuario disponible.

1. Guardar el ticket.

1. En la segunda pestaña deberías ver un toast en la esquina superior derecha con un mensaje similar a:

```text
Ticket actualizado · TK-000001: in_progress
```

### Cómo Funciona Internamente

- `resources/js/app.js` inicializa Echo con el broadcaster `reverb`.
- El navegador autenticado se suscribe al canal privado `ams.tickets`.
- `routes/channels.php` permite escuchar el canal solo a usuarios con permiso `tickets.view` o `tickets.create`.
- `app/Livewire/Ams/Tickets/Index.php` emite `TicketUpdated::dispatch($ticket)` al guardar.
- `app/Events/TicketUpdated.php` publica los datos mínimos del ticket por WebSocket.

### Problemas Frecuentes

- Si no aparece el toast, confirmar que `php artisan reverb:start` esté activo.
- Si el navegador muestra error de conexión WebSocket, revisar `REVERB_HOST`, `REVERB_PORT` y `VITE_REVERB_*`.
- Si cambiaste `.env`, ejecutar `php artisan optimize:clear` y reiniciar `composer run dev`.
- Si usas colas reales, mantener `php artisan queue:work` activo.
- Si la autorización del canal falla, confirmar que el usuario tenga rol `super-admin`, `ams-admin` o permiso para tickets.

## Rutas Para Explorar

- `/login`: inicio de sesión.
- `/register`: registro de usuario requester.
- `/verify-email`: validación OTP para cuentas no verificadas.
- `/dashboard`: métricas operativas AMS.
- `/ams/assets`: gestión de activos.
- `/ams/tickets`: tickets y SLA.
- `/ams/work-orders`: órdenes de trabajo.
- `/ams/inventory`: repuestos y movimientos.
- `/ams/suppliers`: proveedores.
- `/admin/users`: usuarios, roles y reenvío OTP.

El acceso a cada ruta depende de permisos. El usuario `super-admin` puede explorar todos los módulos.

## Calidad Y Validación

Ejecutar pruebas:

```bash
php artisan test
```

Validar formato PHP:

```bash
composer lint
```

Aplicar formato PHP:

```bash
composer format
```

Compilar assets:

```bash
npm run build
```

Validar caches usados en producción:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize:clear
```

## Despliegue

El proyecto incluye:

- `Dockerfile`: imagen productiva PHP/Laravel con assets compilados.
- `cloudbuild.yaml`: pipeline base para instalar dependencias, ejecutar tests, construir imagen, publicar en Artifact Registry y desplegar Cloud Run.
- `.dockerignore`: exclusiones para builds reproducibles.
- `docs/deployment-gcp.md`: pasos y variables para GCP.

El despliegue recomendado separa procesos:

- Cloud Run app: tráfico HTTP.
- Cloud Run worker: `php artisan queue:work`.
- Cloud Run Reverb: `php artisan reverb:start`.
- Cloud SQL MySQL: base transaccional.
- Secret Manager: credenciales y llaves.
- Cloud Storage: adjuntos.
- Cloud Logging: logs vía `stderr`.
