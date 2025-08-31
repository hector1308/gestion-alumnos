#!/usr/bin/env bash
set -euo pipefail

APP_DIR="${1:-app}"

echo "==> Creando proyecto Laravel en: ${APP_DIR}"
composer create-project laravel/laravel "${APP_DIR}"

cd "${APP_DIR}"

echo "==> Requeriendo Breeze"
composer require laravel/breeze --dev
php artisan breeze:install blade

echo "==> Instalando npm y compilando assets"
npm install
npm run build

echo "==> Configurando .env (si no existe)"
if [ ! -f .env ]; then
  cp .env.example .env
fi

echo "==> Agregando WHATSAPP_PREFIX al .env si falta"
if ! grep -q '^WHATSAPP_PREFIX=' .env; then
  echo 'WHATSAPP_PREFIX=+54' >> .env
fi

echo "==> Copiando archivos del overlay"
OVERLAY="../overlay"
rsync -a "${OVERLAY}/" "./"

echo "==> Asegurando disco public para uploads"
php artisan storage:link || true

echo "==> Ejecutando migraciones"
php artisan migrate

echo "==> Seed de usuario admin"
php artisan db:seed --class=AdminUserSeeder

cat <<'EOM'

=====================================================
✔ Proyecto listo

- Usuario admin: admin@example.com / password123
- Listado de usuarios: /admin/users (requiere login)
- Editá .env para tu base de datos y corre:
    php artisan serve

¡Éxitos!
=====================================================
EOM
