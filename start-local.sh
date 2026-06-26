#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")" && pwd)"
FRONTEND_DIR="$ROOT_DIR/frontend"

LARAVEL_PORT="${LARAVEL_PORT:-8000}"
NUXT_PORT="${NUXT_PORT:-3000}"
PHP_BIN="${PHP_BIN:-/opt/homebrew/bin/php}"

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m'

LARAVEL_PID=""
NUXT_PID=""

cleanup() {
    echo -e "${YELLOW}Stopping local services...${NC}"

    if [[ -n "${NUXT_PID:-}" ]]; then
        kill "$NUXT_PID" 2>/dev/null || true
        wait "$NUXT_PID" 2>/dev/null || true
    fi

    if [[ -n "${LARAVEL_PID:-}" ]]; then
        kill "$LARAVEL_PID" 2>/dev/null || true
        wait "$LARAVEL_PID" 2>/dev/null || true
    fi

    echo -e "${GREEN}All local services stopped.${NC}"
}

trap cleanup SIGINT SIGTERM EXIT

require_command() {
    if ! command -v "$1" >/dev/null 2>&1; then
        echo -e "${RED}Missing required command: $1${NC}"
        exit 1
    fi
}

assert_port_free() {
    local port="$1"
    local label="$2"

    if lsof -nP -iTCP:"$port" -sTCP:LISTEN >/dev/null 2>&1; then
        echo -e "${RED}${label} port ${port} is already in use.${NC}"
        lsof -nP -iTCP:"$port" -sTCP:LISTEN || true
        exit 1
    fi
}

wait_for_http() {
    local url="$1"
    local label="$2"
    local timeout=30

    until curl -fsS "$url" >/dev/null 2>&1 || [[ $timeout -le 0 ]]; do
        sleep 1
        ((timeout--))
    done

    if [[ $timeout -le 0 ]]; then
        echo -e "${RED}${label} did not become ready: ${url}${NC}"
        exit 1
    fi
}

echo -e "${CYAN}Checking local dependencies...${NC}"
require_command "$PHP_BIN"
require_command npm
require_command curl
require_command lsof

assert_port_free "$LARAVEL_PORT" "Laravel API"
assert_port_free "$NUXT_PORT" "Nuxt dashboard"

echo -e "${CYAN}Running Laravel migrations...${NC}"
cd "$ROOT_DIR"
"$PHP_BIN" artisan migrate --force

echo -e "${CYAN}Starting Laravel API...${NC}"
"$PHP_BIN" artisan serve --host=127.0.0.1 --port="$LARAVEL_PORT" >/tmp/aibs-laravel.log 2>&1 &
LARAVEL_PID="$!"

wait_for_http "http://127.0.0.1:${LARAVEL_PORT}/api/v1/cases" "Laravel API"

echo -e "${CYAN}Preparing Nuxt dashboard...${NC}"
cd "$FRONTEND_DIR"
if [[ ! -d "node_modules" ]]; then
    npm install
fi

echo -e "${CYAN}Starting Nuxt dashboard...${NC}"
npm run dev -- --host 127.0.0.1 --port "$NUXT_PORT" >/tmp/aibs-nuxt.log 2>&1 &
NUXT_PID="$!"

wait_for_http "http://127.0.0.1:${NUXT_PORT}/" "Nuxt dashboard"

echo -e "${GREEN}====================================================${NC}"
echo -e "${GREEN} Executive and Talent Assessment Intelligence${NC}"
echo -e "${GREEN}====================================================${NC}"
echo ""
echo -e "  ${CYAN}Dashboard${NC}   -> http://127.0.0.1:${NUXT_PORT}/"
echo -e "  ${CYAN}Laravel API${NC} -> http://127.0.0.1:${LARAVEL_PORT}/api/v1/"
echo ""
echo -e "  Press ${YELLOW}Ctrl+C${NC} to stop both services."

wait "$LARAVEL_PID" "$NUXT_PID"
