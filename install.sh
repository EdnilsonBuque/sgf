#!/usr/bin/env bash
# Instalador automatico do SGF
set -e
echo "==> SGF - instalador"

command -v php >/dev/null     || { echo "PHP nao encontrado. Instale PHP 8.3+."; exit 1; }
command -v composer >/dev/null || { echo "Composer nao encontrado."; exit 1; }
command -v mysql >/dev/null    || { echo "Cliente mysql nao encontrado."; exit 1; }

echo "==> Instalando dependencias PHP..."
composer install --no-interaction --prefer-dist

if [ ! -f .env ]; then
  cp .env.example .env
fi

php artisan key:generate --ansi

read -p "MySQL host [127.0.0.1]: " DBH; DBH=${DBH:-127.0.0.1}
read -p "MySQL port [3306]: "        DBP; DBP=${DBP:-3306}
read -p "MySQL user [root]: "        DBU; DBU=${DBU:-root}
read -sp "MySQL password: "          DBPW; echo
read -p "Database name [sgf]: "      DBN; DBN=${DBN:-sgf}

sed -i.bak -E "s|^DB_HOST=.*|DB_HOST=$DBH|; s|^DB_PORT=.*|DB_PORT=$DBP|; s|^DB_USERNAME=.*|DB_USERNAME=$DBU|; s|^DB_PASSWORD=.*|DB_PASSWORD=$DBPW|; s|^DB_DATABASE=.*|DB_DATABASE=$DBN|" .env

echo "==> Criando banco..."
mysql -h"$DBH" -P"$DBP" -u"$DBU" -p"$DBPW" -e "CREATE DATABASE IF NOT EXISTS \`$DBN\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo "==> Migrations + Seed..."
php artisan migrate --seed --force

php artisan storage:link || true

echo ""
echo "============================================="
echo "  SGF instalado com sucesso!"
echo "  Admin: admin@sgf.local / admin123"
echo "  Mailpit: http://localhost:8025"
echo "  Subindo servidor em http://localhost:8000"
echo "============================================="
php artisan serve
