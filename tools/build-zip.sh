#!/bin/sh
# Arma el zip para el website en vivo: carpeta lance-seamless/ SIN tools/, blueprint.json, .gitignore ni .git.
# Usa lo que esta en el ultimo commit (git archive). Uso: sh tools/build-zip.sh [salida.zip]
set -e
cd "$(dirname "$0")/.."
OUT="${1:-../lance-seamless.zip}"
git archive --format=zip --prefix=lance-seamless/ -o "$OUT" HEAD ':!tools' ':!blueprint.json' ':!.gitignore'
unzip -l "$OUT"
if unzip -l "$OUT" | grep -Eq 'tools/|blueprint|\.git|preview-mu|demo-'; then echo "ERROR: el zip trae archivos de desarrollo" >&2; exit 1; fi
echo "Listo: $OUT"
