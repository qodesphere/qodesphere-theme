#!/bin/sh
set -eu

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
THEME_SLUG="$(basename "$ROOT_DIR")"
VERSION="$(node -p "require('./package.json').version")"
STAGE_ROOT="$ROOT_DIR/.tmp-dist"
STAGE_DIR="$STAGE_ROOT/$THEME_SLUG"
RELEASE_DIR="$ROOT_DIR/release"
ZIP_PATH="$RELEASE_DIR/$THEME_SLUG-$VERSION.zip"

rm -rf "$STAGE_ROOT"
mkdir -p "$STAGE_DIR" "$RELEASE_DIR"

rsync -a --delete --exclude-from="$ROOT_DIR/.distignore" "$ROOT_DIR/" "$STAGE_DIR/"

rm -f "$ZIP_PATH"
(
	cd "$STAGE_ROOT"
	zip -rq "$ZIP_PATH" "$THEME_SLUG"
)

rm -rf "$STAGE_ROOT"

echo "Created $ZIP_PATH"
