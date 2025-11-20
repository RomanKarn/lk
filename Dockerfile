FROM mlocati/php-extension-installer:2.4 AS php-extensions-installer

FROM php:8.4-apache

COPY --from=php-extensions-installer /usr/bin/install-php-extensions /usr/bin/install-php-extensions

# Установка системных зависимостей (добавлены wget, gnupg для Chrome; libzip-dev уже есть)
RUN apt-get update && apt-get install -y \
    libicu-dev \
    zip \
    unzip \
    git \
    curl \
    libzip-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    wget \
    gnupg \
    && rm -rf /var/lib/apt/lists/*

# Конфигурация и установка GD (уже есть)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install -j$(nproc) gd zip intl

# Включаем intl (уже есть, но дублируем для ясности)
RUN docker-php-ext-configure intl

# Установка расширений через mlocati (добавлен sockets)
# Установка расширений через mlocati (добавлен sockets)
RUN install-php-extensions \
    amqp \
    bcmath \
    excimer \
    intl \
    pcntl \
    opcache \
    sockets \
    yaml \
    zip

# ─────── НОВЫЙ РАБОЧИЙ БЛОК УСТАНОВКИ CHROME ───────
RUN apt-get update && apt-get install -y \
        ca-certificates \
        wget \
        gnupg \
    && rm -rf /var/lib/apt/lists/*

RUN wget -q -O - https://dl.google.com/linux/linux_signing_key.pub | gpg --dearmor -o /usr/share/keyrings/google-chrome.gpg \
    && echo "deb [arch=amd64 signed-by=/usr/share/keyrings/google-chrome.gpg] http://dl.google.com/linux/chrome/deb/ stable main" > /etc/apt/sources.list.d/google-chrome.list

RUN apt-get update && \
    apt-get install -y google-chrome-stable && \
    rm -rf /var/lib/apt/lists/*

RUN ln -sf /usr/bin/google-chrome /usr/bin/chromium-browser \
    && ln -sf /usr/bin/google-chrome /usr/local/bin/chrome

RUN google-chrome --version || true
# ─────── конец блока Chrome ───────

RUN a2enmod rewrite

# Composer (уже есть)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . /var/www

COPY apache/apache.conf /etc/apache2/sites-available/000-default.conf

RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www

EXPOSE 80

CMD ["apache2-foreground"]