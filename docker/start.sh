#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

cat > /etc/apache2/ports.conf <<EOF
Listen ${PORT}
EOF

cat > /etc/apache2/sites-available/000-default.conf <<EOF
<VirtualHost *:${PORT}>
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

echo "==> Caching konfigurasi dan view Laravel..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan view:cache

echo "==> Menjalankan migrasi database..."
php artisan migrate --force

if [ "${SEED_ON_EMPTY:-true}" = "true" ]; then
    USER_COUNT=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();' 2>/dev/null | tr -d '[:space:]' || echo "-1")
    if [ "$USER_COUNT" = "0" ]; then
        echo "==> Tabel users kosong, menjalankan DatabaseSeeder..."
        php artisan db:seed --force
    else
        echo "==> Seeder dilewati (jumlah akun saat ini: ${USER_COUNT})."
    fi
fi

echo "==> Menjalankan Apache pada port ${PORT}..."
exec apache2-foreground
