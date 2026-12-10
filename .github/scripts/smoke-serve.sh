#!/usr/bin/env bash
# Start the candidate with a fresh MySQL staging fixture and exercise it through Octane.
set -euo pipefail

image=${1:?usage: smoke-serve.sh <image>}
image_id=$(docker image inspect --format '{{.Id}}' "$image")
port=${SMOKE_PORT:-18000}
host=${SMOKE_HOST:-shemane-staging.example.test}
origin="http://127.0.0.1:$port"
script_dir=$(cd -- "$(dirname -- "$0")" && pwd)
network=
mysql=
app=

cleanup() {
  if [[ -n "$app" ]]; then docker rm -fv "$app" >/dev/null 2>&1 || true; fi
  if [[ -n "$mysql" ]]; then docker rm -fv "$mysql" >/dev/null 2>&1 || true; fi
  if [[ -n "$network" ]]; then docker network rm "$network" >/dev/null 2>&1 || true; fi
}
trap cleanup EXIT

network=$(docker network create "shemane-smoke-$$-$RANDOM")
db_password=$(openssl rand -hex 24)
mysql=$(docker run -d --network "$network" --network-alias mysql \
  -e MYSQL_ROOT_PASSWORD="$(openssl rand -hex 24)" \
  -e MYSQL_DATABASE=shemane_smoke -e MYSQL_USER=smoke -e MYSQL_PASSWORD="$db_password" \
  mysql:8.0)

for attempt in $(seq 1 60); do
  if docker exec "$mysql" mysqladmin ping --protocol=tcp -h 127.0.0.1 --silent >/dev/null 2>&1; then
    break
  fi
  if [[ "$attempt" == 60 || $(docker inspect -f '{{.State.Running}}' "$mysql") != true ]]; then
    echo 'FAIL: MySQL did not become ready' >&2
    docker logs --tail 50 "$mysql" >&2
    exit 1
  fi
  sleep 2
done

app_options=(
  --network "$network"
  -e APP_ENV=staging -e 'APP_NAME=Shemane Staging' -e APP_DEBUG=false
  -e APP_URL="http://$host" -e APP_KEY="base64:$(openssl rand -base64 32)"
  -e DEFAULT_CURRENCY=USD -e STORE_COUNTRY=US -e DB_CONNECTION=mysql -e DB_HOST=mysql
  -e DB_DATABASE=shemane_smoke -e DB_USERNAME=smoke -e DB_PASSWORD="$db_password"
  -e CACHE_DRIVER=array -e SESSION_DRIVER=array -e QUEUE_CONNECTION=sync
  -e MAIL_MAILER=array -e LOG_CHANNEL=stderr
)
docker run --rm "${app_options[@]}" --entrypoint php "$image_id" artisan migrate --force --no-interaction
docker run --rm "${app_options[@]}" --entrypoint php "$image_id" artisan db:seed \
  --class=StagingStorefrontSeeder --force --no-interaction
app=$(docker run -d "${app_options[@]}" -p "127.0.0.1:$port:8000" "$image_id")

for attempt in $(seq 1 60); do
  health=$(docker inspect -f '{{.State.Health.Status}}' "$app")
  if [[ "$health" == healthy ]] && curl --noproxy '*' -fsS --max-time 5 -H "Host: $host" "$origin/health" >/dev/null 2>&1; then
    break
  fi
  if [[ "$attempt" == 60 || $(docker inspect -f '{{.State.Running}}' "$app") != true ]]; then
    echo "FAIL: candidate did not become healthy (Docker health: $health)" >&2
    docker logs --tail 50 "$app" >&2
    exit 1
  fi
  sleep 5
done

docker exec "$app" pgrep -x rr >/dev/null
python3 "$script_dir/check-storefront.py" "$origin" --host "$host"
printf 'Storefront passed for %s (%s)\n' "$image" "$image_id"
