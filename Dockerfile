FROM php:8.2-apache

# Set production environment for CodeIgniter 4
ENV CI_ENVIRONMENT=production \
    APACHE_DOCUMENT_ROOT=/var/www/html/public

# Install system dependencies and required PHP extensions (MySQL + CodeIgniter 4 intl/mbstring)
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libicu-dev \
    libonig-dev \
    && docker-php-ext-install mysqli pdo pdo_mysql intl mbstring \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite for CodeIgniter 4 routing (.htaccess)
RUN a2enmod rewrite

# Configure Apache DocumentRoot to /var/www/html/public and allow .htaccess overrides
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    && printf '<Directory /var/www/html/public>\n\tOptions -Indexes +FollowSymLinks\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n' > /etc/apache2/conf-available/ci4-public.conf \
    && a2enconf ci4-public

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies first to leverage Docker layer caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-autoloader

# Copy application files
COPY . .

# Generate optimized autoloader including App/ and Config/ namespaces
RUN composer dump-autoload --optimize --no-dev --no-interaction

# Ensure writable directories exist and Apache www-data owns application files
RUN mkdir -p writable/cache writable/logs writable/session writable/uploads writable/debugbar \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/writable

EXPOSE 80

# Dynamically bind Apache to Render's $PORT (defaults to 80 locally)
CMD ["sh", "-c", "PORT_TO_USE=${PORT:-80}; sed -i \"s/^Listen .*/Listen ${PORT_TO_USE}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:[0-9]*>/<VirtualHost *:${PORT_TO_USE}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
