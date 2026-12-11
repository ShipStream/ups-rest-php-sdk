# openapi-merge 1.5.2 needs PHP <= 8.2 and Symfony YAML < 7, which conflicts with the
# Jane generator, so it runs in its own image. php:8.2-cli is published for amd64 and arm64.
FROM php:8.2-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Outside /root so the merge can run as the host user and write files the host owns.
ENV COMPOSER_HOME=/opt/composer

# cebe/php-openapi 1.8 is incompatible with openapi-merge 1.5.2.
RUN composer global require --no-interaction --no-progress \
        elidrissidev/openapi-merge:1.5.2 \
        cebe/php-openapi:1.7.0

WORKDIR /app
ENTRYPOINT ["/opt/composer/vendor/bin/openapi-merge"]
