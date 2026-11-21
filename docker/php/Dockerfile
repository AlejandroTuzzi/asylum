FROM php:8.4-cli
ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN apt-get update && apt-get install -y --no-install-recommends git unzip && rm -rf /var/lib/apt/lists/* \
 && install-php-extensions pdo_mysql intl gd zip exif bcmath opcache pcntl
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN echo "upload_max_filesize=64M\npost_max_size=70M\nmemory_limit=512M" > /usr/local/etc/php/conf.d/uploads.ini
WORKDIR /var/www
RUN printf "opcache.enable_cli=1\nopcache.memory_consumption=256\nopcache.max_accelerated_files=30000\nopcache.revalidate_freq=2\nrealpath_cache_size=4096K\nrealpath_cache_ttl=600\n" > /usr/local/etc/php/conf.d/zz-dev-perf.ini
