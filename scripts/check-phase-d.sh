#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
FRONTEND_DIR="$ROOT_DIR/frontend"
PHP_BIN="${PHP_BIN:-/opt/homebrew/bin/php}"
COMPOSER_BIN="${COMPOSER_BIN:-/opt/homebrew/bin/composer}"

if [[ -d "$HOME/.nvm/versions/node/v22.23.1/bin" ]]; then
    export PATH="$HOME/.nvm/versions/node/v22.23.1/bin:$PATH"
fi

echo "== Phase D readiness check =="

echo ""
echo "1/7 Backend tests"
cd "$ROOT_DIR"
"$PHP_BIN" artisan test

echo ""
echo "2/7 Frontend tests"
cd "$FRONTEND_DIR"
npm test

echo ""
echo "3/7 Frontend typecheck"
npm run typecheck

echo ""
echo "4/7 Frontend production build"
npm run build

echo ""
echo "5/7 Composer security audit"
cd "$ROOT_DIR"
"$PHP_BIN" "$COMPOSER_BIN" audit --no-interaction

echo ""
echo "6/7 npm security audit"
cd "$FRONTEND_DIR"
npm audit --audit-level=moderate

echo ""
echo "7/7 Git and private-file sanity"
cd "$ROOT_DIR"
git status --short

if git ls-files | grep -E '(^|/)\.env$|database/database\.sqlite|storage/app/private/assessment-inputs|storage/app/private/report-exports|storage/app/private/background-check-exports'; then
    echo "Sensitive local runtime files appear to be tracked."
    exit 1
fi

echo ""
echo "Phase D readiness check passed."
