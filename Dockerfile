FROM dunglas/frankenphp:php8.3

# Instal ekstensi PHP yang umum dibutuhkan Laravel
RUN install-php-extensions \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    intl

# Instal Composer dan Node.js (untuk npm run build)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN apt-get update && apt-get install -y nodejs npm && rm -rf /var/lib/apt/lists/*

WORKDIR /app

# Salin seluruh kode proyek
COPY . .

# Instal dependensi PHP (vendor) & build aset frontend
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm ci && npm run build

# Pastikan folder storage dan cache dapat ditulis
RUN chmod -R 775 storage bootstrap/cache

# Jalankan server Laravel di port 8080
ENV SERVER_NAME=:8080
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]