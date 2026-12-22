#!/bin/sh
set -eu
cd "$(dirname "$0")"
case "${1:-6}" in 5|6) major=${1:-6} ;; *) exit 2 ;; esac
root=".sandbox/v$major"
mkdir -p "$root/site/plugins/kirby-plandalf"
if [ ! -f "$root/kirby/bootstrap.php" ]; then
  (cd "$root"
   echo '{"config":{"allow-plugins":{"getkirby/composer-installer":true}}}' > composer.json
   composer require "getkirby/cms:^$major" --no-interaction)
fi
cp tests/front.php "$root/index.php"
cp -R tests/content tests/site "$root/"
cp index.php index.js composer.json block.php Elements.php fields.php "$root/site/plugins/kirby-plandalf/"
cd "$root"
exec php -S "127.0.0.1:${PORT:-28765}" index.php
