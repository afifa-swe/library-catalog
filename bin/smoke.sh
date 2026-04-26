#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."

echo ">>> docker compose ps"
docker compose ps

echo
echo ">>> migrations"
docker compose exec -T php php yii migrate --interactive=0

echo
echo ">>> homepage"
curl -sS -o /dev/null -w "HTTP %{http_code}\n" http://localhost:8080/

echo
echo ">>> /book"
curl -sS -o /dev/null -w "HTTP %{http_code}\n" http://localhost:8080/book

echo
echo ">>> /report"
curl -sS -o /dev/null -w "HTTP %{http_code}\n" http://localhost:8080/report

echo
echo ">>> queue status"
docker compose exec -T php php yii queue/info || true
