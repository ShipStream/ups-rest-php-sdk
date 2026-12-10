#!/bin/bash
# Regenerates src/Api from the OpenAPI definitions in openapi/.
# Requires Docker and PHP 8.3+, and `composer install` beforehand.

set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")"

# Merge the individual OpenAPI definitions into a single file
docker build -q -t ups-rest-php-sdk/openapi-merge tools/openapi-merge > /dev/null
rm -f openapi.yaml
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD":/app ups-rest-php-sdk/openapi-merge \
    --resolve-references 0 \
    -o openapi.yaml \
    openapi/Base.yaml \
    openapi/*.yaml

# Generate API classes
rm -rf src/Api
php -d memory_limit=1G vendor/bin/jane-openapi generate -c .jane-openapi.php

# Jane generates models with public properties only: add the getters and setters the SDK exposes
php tools/generate-model-accessors.php src/Api/Model
