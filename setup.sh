#!/bin/bash
# Подтягивает недостающие зависимости плагинов после клонирования репозитория
# (composer-вендоры не хранятся в git — см. .gitignore).
set -e

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_ROOT"

for tool in composer curl unzip; do
  if ! command -v "$tool" >/dev/null 2>&1; then
    echo "✗ Не найдена команда '$tool'. Установи её и запусти скрипт снова." >&2
    exit 1
  fi
done

echo "→ Query Monitor: composer install --no-dev..."
(cd wp-content/plugins/query-monitor && composer install --no-dev)

echo "→ Safe SVG: composer.json в этой копии плагина отсутствует (дев-чекаут без сборки vendor/)."
echo "  Перекачиваю официальный релиз с wp.org — там vendor/ уже собран..."
SAFE_SVG_DIR="wp-content/plugins/safe-svg"
TMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TMP_DIR"' EXIT

curl -sSL "https://downloads.wordpress.org/plugin/safe-svg.zip" -o "$TMP_DIR/safe-svg.zip"
unzip -q "$TMP_DIR/safe-svg.zip" -d "$TMP_DIR"
rm -rf "$SAFE_SVG_DIR"
mv "$TMP_DIR/safe-svg" "$SAFE_SVG_DIR"

echo ""
echo "✓ Зависимости плагинов установлены:"
echo "  - Query Monitor — vendor/ собран через composer"
echo "  - Safe SVG — заменён на свежий релиз с wp.org (со встроенным vendor/)"
