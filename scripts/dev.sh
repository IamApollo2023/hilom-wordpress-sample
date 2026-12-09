#!/usr/bin/env bash
# Boot the Hilom Studio WordPress site locally with WordPress Playground.
# Everything (plugins, theme, pages, settings) is rebuilt from blueprint.json
# on each start, so the repo is the single source of truth.
set -euo pipefail
cd "$(dirname "$0")/.."
ROOT="$PWD"
mkdir -p static-export
exec pnpm dlx @wp-playground/cli@latest server \
  --port=4450 \
  --site-url="http://localhost:4450" \
  --php=8.3 \
  --blueprint=./blueprint.json \
  --blueprint-may-read-adjacent-files \
  --mount="$ROOT/theme/hilom:/wordpress/wp-content/themes/hilom" \
  --mount="$ROOT/plugins/hilom-site:/wordpress/wp-content/plugins/hilom-site" \
  --mount="$ROOT/content:/hilom-content" \
  --mount="$ROOT/static-export:/static-export"
