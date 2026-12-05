FROM mcr.microsoft.com/devcontainers/php:8.2

RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql pgsql pdo_mysql \
    && rm -rf /var/lib/apt/lists/*
