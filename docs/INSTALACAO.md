# Guia de Instalacao

## 1. Requisitos
- PHP 8.3 com extensoes: `mbstring, openssl, pdo_mysql, tokenizer, xml, ctype, json, bcmath, fileinfo, gd ou imagick`
- Composer 2.6+
- MySQL 8+
- Mailpit (opcional, recomendado para dev): https://github.com/axllent/mailpit

## 2. Instalacao automatica
```bash
unzip sgf.zip && cd sgf
bash install.sh
```

## 3. Instalacao manual
```bash
composer install
cp .env.example .env
php artisan key:generate
```
Edite o `.env`:
```dotenv
DB_DATABASE=sgf
DB_USERNAME=root
DB_PASSWORD=secret
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
```
Depois:
```bash
mysql -uroot -p -e "CREATE DATABASE sgf CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Acesse `http://localhost:8000`.

## 4. Mailpit
```bash
mailpit  # sobe SMTP em 1025 e UI em 8025
```

## 5. Producao (Apache/Nginx)
- DocumentRoot apontando para `public/`
- Permita writes em `storage/` e `bootstrap/cache/`
- Defina `APP_ENV=production`, `APP_DEBUG=false`
- Configure HTTPS
- Rode `php artisan config:cache route:cache view:cache`
