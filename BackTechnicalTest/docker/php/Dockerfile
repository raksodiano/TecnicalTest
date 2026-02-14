FROM php:8.1.34-fpm-alpine3.21

ARG UID=1000
ARG GID=1000

ENV UID=${UID}
ENV GID=${GID}
ENV TZ=America/Lima

# Instalar dependencias del sistema y PHP
RUN apk --no-cache add \
    tzdata \
    postgresql-dev \
    libzip-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    bash \
    supervisor \
    shadow \
    curl \
    git \
    libxml2-dev \
    oniguruma-dev \
    icu-dev \
    zlib-dev \
    mysql-client

# Crear grupo y usuario
RUN addgroup -g ${GID} laravel && \
    adduser -D -u ${UID} -G laravel -s /bin/bash laravel

# Establecer el directorio de trabajo
WORKDIR /var/www/html

# Instalar extensiones PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install \
    gd \
    zip \
    exif \
    pdo_mysql \
    pdo_pgsql \
    opcache \
    mbstring \
    xml \
    bcmath \
    intl \
    dom

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Configurar php-fpm para usar el usuario laravel
RUN sed -i "s/user = www-data/user = laravel/" /usr/local/etc/php-fpm.d/www.conf && \
    sed -i "s/group = www-data/group = laravel/" /usr/local/etc/php-fpm.d/www.conf

# Asegurar que PHP-FPM escuche en 0.0.0.0 (Docker)
RUN echo "listen = 0.0.0.0:9000" >> /usr/local/etc/php-fpm.d/zz-docker.conf

# Crear carpeta para Supervisor
RUN mkdir -p /etc/supervisor.d
RUN mkdir -p /var/log/supervisor && chown laravel:laravel /var/log/supervisor


# Copiar configuración de supervisord
COPY ./docker/php/supervisord.conf /etc/supervisord.conf
COPY ./docker/php/supervisor-laravel-worker.ini /etc/supervisor.d/laravel-worker.ini

# Establecer permisos de aplicación
COPY ./src /var/www/html
RUN chown -R laravel:laravel /var/www/html

# Cambiar a usuario
USER laravel

# Ejecutar supervisor al iniciar el contenedor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]
