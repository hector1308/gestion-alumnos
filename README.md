# Laravel Users Admin Starter

Este paquete crea un **proyecto listo para clonar** que configura Laravel + Breeze + políticas + validaciones + vistas y rutas para:
- Campos extra en `users`: `is_admin`, `phone`, `professional_url`, `photo_path`
- Seeder de admin por defecto
- Policies: `viewAny`, `view`, `update`
- Vistas Blade: listado, detalle y edición de usuarios
- FormRequest + Tailwind (via Breeze)
- Middleware `auth`, rutas `/admin/users`
- Prefijo de país WhatsApp configurable en `.env` (`WHATSAPP_PREFIX`)

## Requisitos
- PHP 8.2+
- Composer
- Node.js + NPM
- MySQL
- Extensiones típicas: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo

## Uso rápido
```bash
# 1) Descomprimir el ZIP
unzip laravel-users-admin-starter.zip
cd laravel-users-admin-starter

# 2) Ejecutar el bootstrap (crea y configura el proyecto dentro de ./app)
# Cambiá el nombre del proyecto si querés (por defecto: app)
bash bootstrap.sh app
```

Al finalizar:
- Editá `.env` dentro de `./app`, configura tu DB y opcionalmente `WHATSAPP_PREFIX=+54`.
- Ejecutá el servidor: `php artisan serve` (dentro de `./app`).
- Credenciales admin por defecto:
  - **Email:** admin@example.com
  - **Password:** password123

## Notas
- El formulario de **registro** (Breeze) exige foto de perfil. El archivo se guarda en `storage/app/public/profiles`. Se crea el enlace con `php artisan storage:link`.
- Las páginas de administración viven en `/admin/users` (requieren login y rol admin).
