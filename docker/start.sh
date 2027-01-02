#!/bin/sh
set -e

# Pastikan direktori runtime Laravel tersedia
mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    bootstrap/cache

# Pastikan konfigurasi dibaca dari environment variable Railway terbaru
php artisan config:clear

# Jalankan migrasi otomatis dengan retry ringan jika database belum siap
ATTEMPT=1
MAX_ATTEMPTS=5
until php artisan migrate --force; do
    if [ "$ATTEMPT" -ge "$MAX_ATTEMPTS" ]; then
        echo "Migrasi database gagal setelah ${MAX_ATTEMPTS} percobaan."
        exit 1
    fi
    echo "Database belum siap (percobaan ${ATTEMPT}/${MAX_ATTEMPTS}), mencoba lagi dalam 3 detik..."
    ATTEMPT=$((ATTEMPT + 1))
    sleep 3
done

# Jalankan seeder secara idempotent (bisa dimatikan dengan RUN_SEEDER=false di Railway)
if [ "${RUN_SEEDER:-true}" = "true" ]; then
    echo "Menjalankan seeder database (idempotent)..."
    php artisan db:seed --force
fi

# Cache tampilan Blade untuk performa runtime
php artisan view:cache

# Gunakan PORT dari Railway (fallback 8000 untuk lokal/Docker Compose)
SERVER_PORT="${PORT:-8000}"
echo "Menjalankan SIMAK-Lite pada 0.0.0.0:${SERVER_PORT}..."
exec php artisan serve --host=0.0.0.0 --port="${SERVER_PORT}"
