FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set working directory
WORKDIR /var/www

# Copy composer files first for better caching
COPY composer.json composer.lock ./

# Copy essential Laravel files needed for composer scripts
COPY artisan ./
COPY bootstrap/ ./bootstrap/
COPY app/ ./app/
COPY config/ ./config/
COPY database/ ./database/
COPY resources/ ./resources/
COPY routes/ ./routes/
COPY storage/ ./storage/
COPY .env.example ./

# Install dependencies
RUN composer install --optimize-autoloader --no-interaction

# Copy remaining application files
COPY . /var/www

# Create user with UID/GID 1000:1000
RUN groupadd -g 1000 laravel && \
    useradd -u 1000 -g laravel -m laravel

# Set proper permissions
RUN chown -R laravel:laravel /var/www && \
    chmod -R 755 /var/www/storage && \
    chmod -R 755 /var/www/bootstrap/cache

# Create .env file with Docker settings
RUN cp .env.example .env && \
    sed -i 's/DB_CONNECTION=sqlite/DB_CONNECTION=mysql/' .env && \
    sed -i 's/# DB_HOST=127.0.0.1/DB_HOST=db/' .env && \
    sed -i 's/# DB_PORT=3306/DB_PORT=3306/' .env && \
    sed -i 's/# DB_DATABASE=laravel/DB_DATABASE=laravel/' .env && \
    sed -i 's/# DB_USERNAME=root/DB_USERNAME=laravel/' .env && \
    sed -i 's/# DB_PASSWORD=/DB_PASSWORD=secret/' .env && \
    sed -i 's/REDIS_HOST=127.0.0.1/REDIS_HOST=redis/' .env && \
    sed -i 's/SESSION_DRIVER=database/SESSION_DRIVER=redis/' .env && \
    sed -i 's/QUEUE_CONNECTION=database/QUEUE_CONNECTION=redis/' .env && \
    sed -i 's/CACHE_STORE=database/CACHE_STORE=redis/' .env && \
    sed -i 's/APP_URL=http:\/\/localhost/APP_URL=http:\/\/localhost:8001/' .env

# Generate application key
RUN php artisan key:generate --no-interaction

# Change current user to laravel
USER laravel

# Expose port 9000 and start php-fpm server
EXPOSE 9000
CMD ["php-fpm"] 