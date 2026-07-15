FROM php:8.2-fpm

# Set working directory
WORKDIR /var/www/html

# Install dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    zip \
    unzip \
    git \
    curl \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    ca-certificates \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql zip exif pcntl gd

# Install composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Configure Composer
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN mkdir -p /var/www/.composer/cache

# Copy composer files
COPY composer.json composer.lock ./

# Install composer dependencies (prod only)
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress --prefer-dist

# Copy application files
COPY . .
# RUN chmod -R 775 storage bootstrap/cache && \
#     chown -R www-data:www-data storage bootstrap/cache

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Generate JWT secret (optional, disable if not needed)
RUN if [ -f "artisan" ]; then php artisan jwt:secret --force || echo "JWT generation failed"; fi

# Expose port
EXPOSE 8080

# Use PHP's built-in server (recommended for Cloud Run) or keep FPM + Nginx if absolutely needed
CMD php -S 0.0.0.0:8080 -t public


# FROM php:8.2-fpm

# # Set working directory
# WORKDIR /var/www/html

# # Install dependencies
# RUN apt-get update && apt-get install -y \
#     build-essential \
#     libpng-dev \
#     libjpeg62-turbo-dev \
#     libfreetype6-dev \
#     locales \
#     zip \
#     jpegoptim optipng pngquant gifsicle \
#     vim \
#     unzip \
#     git \
#     curl \
#     libzip-dev \
#     libonig-dev \
#     libxml2-dev \
#     openssl \
#     nginx \
#     ca-certificates
    
# # Clear cache
# RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# # Install PHP extensions
# RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
#     docker-php-ext-install pdo_mysql zip exif pcntl gd

# # Install composer
# COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# # Create SSL directory, generate self-signed certificate and set permissions
# RUN mkdir -p /etc/nginx/ssl && \
#     openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
#     -keyout /etc/nginx/ssl/nginx.key -out /etc/nginx/ssl/nginx.crt \
#     -subj "/C=ID/ST=Jakarta/L=Jakarta/O=Alomos/OU=IT/CN=alomos.ai" && \
#     chmod -R 755 /etc/nginx/ssl

# # Install dependencies for networking troubleshooting and update CA certificates
# RUN apt-get update && apt-get install -y iputils-ping dnsutils && update-ca-certificates

# # Configure Composer
# ENV COMPOSER_ALLOW_SUPERUSER=1
# RUN mkdir -p /var/www/.composer/cache

# # Copy composer files first for better layer caching
# COPY composer.json composer.lock ./

# # Install composer dependencies
# RUN composer install --no-interaction --no-dev --optimize-autoloader --no-scripts --no-progress --prefer-dist

# # Copy the rest of the application
# COPY . .

# # Set permissions
# RUN chown -R www-data:www-data /var/www/html

# # Generate application key (only if composer succeeded)
# RUN if [ -f "artisan" ]; then php artisan jwt:secret --force || echo "Failed to generate JWT secret"; fi

# # Copy entrypoint script and set permissions
# # COPY docker-entrypoint.sh /usr/local/bin/
# # RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# # Expose port 80
# EXPOSE 8080

# # Use entrypoint script to run migrations when container starts
# # ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
# CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]