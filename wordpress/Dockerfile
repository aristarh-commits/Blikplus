# Образ сайта ПКБ БЛИК+: Apache + PHP 8.3 + WordPress 7.1.5 + wp-cli.
#
# Ядро WordPress лежит в образе (/var/www/blik), а не в томе: обновление ядра =
# новая версия базового образа и пересборка. В томе wp_content живут только
# загрузки, сторонние плагины и их переводы. Тема и mu-плагин из репозитория
# кладутся в /opt/blik/wp-content и при каждом старте копируются в том
# (см. docker/entrypoint.sh).
#
# Сборка работает без интернета: нужны только два базовых образа.

FROM wordpress:7.1.5-php8.3-apache

# wp-cli: сам phar берём из официального образа, а /usr/local/bin/wp — обёртка,
# которая запускает его от www-data (чтобы файлы в томе принадлежали веб-серверу).
COPY --from=wordpress:cli-php8.3 /usr/local/bin/wp /usr/local/lib/wp-cli.phar

ENV WP_CLI_CONFIG_PATH=/etc/wp-cli/config.yml \
    WP_CLI_CACHE_DIR=/tmp/wp-cli/cache \
    WP_CLI_PACKAGES_DIR=/tmp/wp-cli/packages \
    WP_CLI_DISABLE_AUTO_CHECK_UPDATE=1

# Ядро: из /usr/src/wordpress в /var/www/blik. Базовый wp-content ядра
# (index.php-заглушки и запасная тема twentytwentyfive) уходит в /opt/blik/wp-content.
RUN set -eux; \
    mkdir -p /var/www/blik /opt/blik; \
    cp -a /usr/src/wordpress/. /var/www/blik/; \
    rm -f /var/www/blik/readme.html \
          /var/www/blik/license.txt \
          /var/www/blik/wp-config-sample.php \
          /var/www/blik/wp-config-docker.php; \
    mv /var/www/blik/wp-content /opt/blik/wp-content; \
    rm -rf /opt/blik/wp-content/plugins/akismet \
           /opt/blik/wp-content/plugins/hello.php; \
    find /opt/blik/wp-content/themes -mindepth 1 -maxdepth 1 -type d \
         ! -name twentytwentyfive -exec rm -rf {} +; \
    mkdir -p /var/www/blik/wp-content /opt/blik/wp-content/languages; \
    # .htaccess Apache не читает (AllowOverride None, правила — в apache-blik.conf).
    # Файл нужен только затем, чтобы экран «Постоянные ссылки» не просил
    # «обновить .htaccess вручную».
    printf '# Не используется: правила адресов заданы в конфигурации Apache (apache-blik.conf).\n' > /var/www/blik/.htaccess; \
    # Ядро принадлежит root — WordPress не может его переписать (обновления ядра — через образ).
    chown -R root:root /var/www/blik /opt/blik; \
    chown www-data:www-data /var/www/blik/wp-content /var/www/blik/.htaccess; \
    # Настройки wp-cli: путь к сайту и mod_rewrite (иначе wp-cli считает, что его нет).
    mkdir -p /etc/wp-cli; \
    printf 'path: /var/www/blik\napache_modules:\n  - mod_rewrite\n' > /etc/wp-cli/config.yml

# Apache: свой виртуальный хост, нужные модули. Сжатие делает Caddy, поэтому deflate выключен.
COPY docker/apache-blik.conf /etc/apache2/sites-available/blik.conf
RUN set -eux; \
    a2enmod rewrite remoteip headers expires; \
    a2dismod -f deflate; \
    a2disconf remoteip security serve-cgi-bin other-vhosts-access-log; \
    a2dissite 000-default; \
    a2ensite blik; \
    apache2ctl -t

# PHP: production-основа + наши настройки (zz- — чтобы загрузиться последним).
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-blik.ini
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/wp-config.php /var/www/blik/wp-config.php
COPY docker/wp-cli.sh /usr/local/bin/wp
COPY docker/entrypoint.sh /usr/local/bin/blik-entrypoint.sh
# chmod отдельно: права «исполняемый» могут потеряться при копировании папки (zip, Windows).
# sed убирает CRLF, если файлы сохранили в Windows.
RUN set -eux; \
    sed -i 's/\r$//' /usr/local/bin/wp /usr/local/bin/blik-entrypoint.sh; \
    chmod 0755 /usr/local/bin/wp /usr/local/bin/blik-entrypoint.sh; \
    chmod 0644 /var/www/blik/wp-config.php

# Русский языковой пакет ядра (без .po: WordPress 7 читает .l10n.php и .mo).
COPY vendor/wp-ru_RU-7.1.5.zip /tmp/wp-ru_RU.zip
RUN set -eux; \
    php -r '$z = new ZipArchive(); if ($z->open($argv[1]) !== true) { exit(1); } $z->extractTo($argv[2]); $z->close();' \
        /tmp/wp-ru_RU.zip /opt/blik/wp-content/languages; \
    rm -f /tmp/wp-ru_RU.zip /opt/blik/wp-content/languages/*.po; \
    test -f /opt/blik/wp-content/languages/ru_RU.l10n.php

# Наш wp-content (тема, mu-плагин) — последним слоем: меняется чаще всего.
COPY wp-content/ /opt/blik/wp-content/
RUN chown -R root:root /opt/blik && chmod -R a+rX /opt/blik

WORKDIR /var/www/blik

# Базовый образ объявляет VOLUME /var/www/html — он не используется.
ENTRYPOINT ["blik-entrypoint.sh"]
CMD ["apache2-foreground"]
