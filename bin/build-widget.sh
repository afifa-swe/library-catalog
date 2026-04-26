#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
docker run --rm \
    -v "$PWD/web/widgets/authors-picker:/app" \
    -w /app \
    node:20-alpine \
    sh -c "npm install --no-audit --no-fund && npm run build"
