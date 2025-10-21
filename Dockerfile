FROM php:8.2-fpm

# Обновляем пакеты и устанавливаем зависимости
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    default-mysql-client \
    gnupg \
    nano

# Устанавливаем Node.js
RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs

# Очистка кеша
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# PHP расширения
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Рабочая директория
WORKDIR /var/www/html

# Устанавливаем safe.directory для git чтобы избежать ошибки владения
RUN git config --global --add safe.directory /var/www/html

# Копируем остальные файлы
COPY . .

# Устанавливаем PHP зависимости
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Устанавливаем Node.js зависимости
RUN npm install

# Билд приложения Front-End
RUN npm run build

# Права на запись
RUN chown -R www-data:www-data /var/www/html/storage
RUN chown -R www-data:www-data /var/www/html/bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8000

# Инициализация таблиц и моков
RUN php artisan migrate:fresh
RUN php artisan db:seed

# Запуск сервера на порту 8000
CMD sh -c "php artisan serve --host=0.0.0.0 --port=8000"
