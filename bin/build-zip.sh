#!/usr/bin/env bash
# Builds smokyframe.zip from the committed files.
set -euo pipefail
cd "$(dirname "$0")/.."
npm run build --silent
git archive --format=zip --prefix=smokyframe/ -o smokyframe.zip HEAD
echo "smokyframe.zip created"
