FROM php:8.3-cli

# Instal paket sistem (termasuk ca-certificates untuk SSL TiDB Cloud) dan ekstensi PHP standar Laravel
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    git \
    unzip \
    libcurl4-openssl-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libonig-dev \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    && update-ca-certificates \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        xml \
        bcmath \
        zip \
        gd \
    && (php -m | grep -qi '^curl$' || docker-php-ext-install curl) \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Salin Composer dari image resmi Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin seluruh kode sumber aplikasi
COPY . .

# Instal dependensi PHP produksi tanpa dev-dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Siapkan direktori storage/cache serta izin eksekusi start.sh (normalisasi LF)
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && sed -i 's/\r$//' start.sh \
    && chmod +x start.sh

EXPOSE 8000

CMD ["./start.sh"]
