#!/bin/sh
set -eu
composer validate --strict
for file in *.php tests/*.php tests/site/*/*.php; do php -l "$file"; done
node --check index.js
php tests/check.php
for v in 5 6; do
  root=".sandbox/v$v"
  mkdir -p "$root"
  PORT=$(php -r '$s=stream_socket_server("tcp://127.0.0.1:0"); echo explode(":",stream_socket_get_name($s,false))[1];')
  export PORT
  ./sandbox.sh "$v" >"$root/server.log" 2>&1 &
  pid=$!
  trap 'kill "$pid" 2>/dev/null || true' EXIT
  url="http://127.0.0.1:$PORT"
  until grep -q "Development Server .* started" "$root/server.log"; do
    kill -0 "$pid" 2>/dev/null || { cat "$root/server.log"; exit 1; }
    sleep 0.2
  done
  for pass in first cached; do
    curl -fsS "$url/" > "$root/$pass.html"
    diff -u tests/expected.html "$root/$pass.html"
  done
  test -n "$(find "$root/site/cache/127.0.0.1_$PORT/pages" -name '*.cache')"
  curl -fsS "$url/empty" > "$root/empty.html"
  grep -q 'Kirby fixture' "$root/empty.html"
  if grep -q 'plandalf' "$root/empty.html"; then exit 1; fi
  kill "$pid"
  wait "$pid" 2>/dev/null || true
  trap - EXIT
  (cd "$root"
   php -r 'require "kirby/bootstrap.php"; $app = new Kirby\Cms\App();
     $keys = Kirby\Cms\Fieldsets::factory()->keys();
     if (array_diff(["heading", "plandalf-buy", "plandalf-inline", "plandalf-timer"], $keys)) exit(1);
     echo "Kirby ", $app->version(), " passed HTTP, cache and fieldset checks\n";'
   php -r 'require "kirby/bootstrap.php"; $app = new Kirby\Cms\App(["options" => ["blocks.fieldsets" => ["text"]]]);
     if (Kirby\Cms\Fieldsets::factory()->keys() !== ["text"]) exit(1);')
done
