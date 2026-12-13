#!/bin/bash
# Copies the Forest & Timber Network pages from the theme to the standalone
# /charts/ URLs (https://mitsue.it/charts/mitsue_relations_network_{en,jp}.html).
# Called by deploy-mitsue after the git pull, so /charts/ never goes stale.
set -euo pipefail
THEME="$(cd "$(dirname "$0")/.." && pwd)"
CHARTS="${CHARTS_DIR:-/home/mitsue.it/public_html/charts}"
for l in en jp; do
  install -o mitsue.it -g mitsue.it -m 644 "$THEME/assets/network/forest-timber-network-$l.html" "$CHARTS/mitsue_relations_network_$l.html"
done
echo "Synced /charts/ network pages from theme."
