#!/usr/bin/env bash
set -euo pipefail

APP_DIR="/var/www/trunamangguh"
DOMAIN="absen.trunamangguh.devcoreit.tech"
DB_NAME="trunamangguh_orgsys_db"
DB_USER="trunamangguh_usr"
SQL_FILE="$APP_DIR/database_latest.sql"
if [ ! -f "$SQL_FILE" ]; then
  SQL_FILE="$APP_DIR/if0_41371433_orgsys (3).sql"
fi
SYNC_DB="${1:-}"

echo "=== [1/6] Memastikan PHP-FPM, ekstensi PHP, Composer, Nginx, dan MySQL terpasang ==="
sudo apt-get update -y
sudo apt-get install -y nginx mysql-server composer unzip \
  php-fpm php-mysql php-intl php-mbstring php-xml php-gd php-zip php-curl

cd "$APP_DIR"

echo "=== [2/6] Install dependensi Composer (production) ==="
export COMPOSER_ALLOW_SUPERUSER=1
composer install --no-dev --optimize-autoloader

echo "=== [3/6] Menyiapkan database terpisah ($DB_NAME) ==="
if [ ! -f "$APP_DIR/.env" ]; then
  DB_PASS=$(openssl rand -hex 16)
  ENC_KEY=$(openssl rand -hex 32)
  ADMIN_PASS=$(openssl rand -base64 12 | tr -dc 'A-Za-z0-9' | head -c 12)

  sudo mysql -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  sudo mysql -e "CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
  sudo mysql -e "ALTER USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
  sudo mysql -e "GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost'; FLUSH PRIVILEGES;"

  TABLE_COUNT=$(sudo mysql -N -s -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$DB_NAME';")
  if [ "$TABLE_COUNT" -eq 0 ] || [ "$SYNC_DB" = "--sync-db" ]; then
    if [ -f "$SQL_FILE" ]; then
      echo "Mengimpor database terbaru ($SQL_FILE) ke $DB_NAME..."
      if [ "$SYNC_DB" = "--sync-db" ]; then
        sudo mysql -e "DROP DATABASE IF EXISTS \`$DB_NAME\`; CREATE DATABASE \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
        sudo mysql -e "GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost'; FLUSH PRIVILEGES;"
      fi
      sed -E 's/DEFINER=`[^`]+`@`[^`]+`//g' "$SQL_FILE" | sudo mysql "$DB_NAME"
    fi
  fi

  cat << EOF > "$APP_DIR/.env"
CI_ENVIRONMENT = production

app.baseURL = 'https://$DOMAIN/'
app.CSPEnabled = false

database.default.hostname = localhost
database.default.database = $DB_NAME
database.default.username = $DB_USER
database.default.password = $DB_PASS
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306

encryption.key = hex2bin:$ENC_KEY

session.driver = 'CodeIgniter\Session\Handlers\FileHandler'
CI_ADMIN_PASSWORD = $ADMIN_PASS
EOF
  echo "File .env dibuat. CI_ADMIN_PASSWORD=$ADMIN_PASS"
else
  echo "File .env sudah ada, konfigurasi database dipertahankan."
  if [ "$SYNC_DB" = "--sync-db" ] && [ -f "$SQL_FILE" ]; then
    echo "Sinkronisasi ulang database ($SQL_FILE) ke $DB_NAME..."
    sudo mysql -e "DROP DATABASE IF EXISTS \`$DB_NAME\`; CREATE DATABASE \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    DB_PASS_EXISTING=$(grep -E '^database.default.password' "$APP_DIR/.env" | cut -d '=' -f2- | xargs)
    if [ -n "$DB_PASS_EXISTING" ]; then
      sudo mysql -e "CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS_EXISTING'; GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost'; FLUSH PRIVILEGES;"
    fi
    sed -E 's/DEFINER=`[^`]+`@`[^`]+`//g' "$SQL_FILE" | sudo mysql "$DB_NAME"
  fi
fi

echo "=== [4/6] Amankan file & atur permission writable ==="
rm -f "$APP_DIR/public/fix_db.php"
mkdir -p "$APP_DIR/writable/cache" "$APP_DIR/writable/logs" "$APP_DIR/writable/session" "$APP_DIR/writable/uploads" "$APP_DIR/writable/debugbar"
sudo chown -R www-data:www-data "$APP_DIR/writable"
sudo chmod -R 775 "$APP_DIR/writable"

echo "=== [5/6] Konfigurasi Nginx untuk $DOMAIN ==="
if grep -q "443 ssl" /etc/nginx/sites-available/trunamangguh 2>/dev/null; then
  echo "Konfigurasi Nginx SSL sudah ada, dipertahankan."
  sudo sed -i 's|root /var/www/trunamangguh/public;|root /var/www/trunamangguh;|g' /etc/nginx/sites-available/trunamangguh
else
  PHP_SOCK=$(ls /run/php/php*-fpm.sock | head -n 1)
  if [ -z "$PHP_SOCK" ]; then
    echo "ERROR: Socket PHP-FPM tidak ditemukan di /run/php/"
    exit 1
  fi
  sed "s|__PHP_FPM_SOCK__|$PHP_SOCK|g" "$APP_DIR/nginx.trunamangguh.conf" | sudo tee /etc/nginx/sites-available/trunamangguh >/dev/null
  sudo ln -sf /etc/nginx/sites-available/trunamangguh /etc/nginx/sites-enabled/trunamangguh
fi
sudo nginx -t && sudo systemctl reload nginx

echo "=== [6/6] Memasang SSL Let's Encrypt (jika belum ada) ==="
if [ ! -d "/etc/letsencrypt/live/$DOMAIN" ]; then
  sudo certbot --nginx -d "$DOMAIN" --non-interactive --agree-tos -m admin@devcoreit.tech || \
    echo "Certbot dilewati/gagal — jalankan manual: sudo certbot --nginx -d $DOMAIN"
fi

echo "=== SELESAI! Website siap di https://$DOMAIN ==="
