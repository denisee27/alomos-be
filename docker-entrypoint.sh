#!/bin/bash
set -e

echo "Waiting for MySQL to be ready..."
# Tunggu hingga MySQL siap menerima koneksi
until php -r "try {new PDO('mysql:host=mysql-alomos;dbname=db_alomos', 'alomos', 'dbalomos123');echo 'connected\n';} catch(PDOException \$e) {echo \$e->getMessage();echo '\nMySQL is unavailable - sleeping';sleep(2);return 0;}" 2>/dev/null; do
  sleep 1
done

echo "MySQL is up - executing migrations"
# Jalankan migrasi database
php artisan migrate --force

# Pastikan konfigurasi Nginx tersedia
if [ -d "/etc/nginx/conf.d" ]; then
  echo "Nginx configuration directory exists"
else
  echo "Creating Nginx configuration directory"
  mkdir -p /etc/nginx/conf.d
fi

# Jalankan perintah yang diberikan (biasanya php-fpm dan nginx)
exec "$@"