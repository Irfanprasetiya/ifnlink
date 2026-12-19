FROM php:8.3-cli

# Install ekstensi PHP & kebutuhan Laravel
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev libxml2-dev libzip-dev libicu-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip intl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Salin seluruh file proyek
COPY . .

# Install dependency PHP (tanpa dev)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Set permission storage & cache
RUN chmod -R 775 storage bootstrap/cache

# Port default (Wasmer biasanya membaca env PORT)
EXPOSE 8080

# Jalankan server Laravel
CMD php artisan config:clear && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
