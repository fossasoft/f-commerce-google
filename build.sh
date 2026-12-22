#!/usr/bin/env bash
# Builds google_tag.fcmod.zip and its .sha256 from package/
# Usage: ./build.sh [folder]   (default: the repository's dist/)
set -euo pipefail
here=$(cd "$(dirname "$0")" && pwd)
out=${1:-$here/dist}
if [[ $# -eq 0 && -d "$here/../../upload" ]]; then
  out=$here/../../dist
fi
mkdir -p "$out"
out=$(cd "$out" && pwd)

# The file name is the extension's code: never put the version in it
rm -f "$out/google_tag.fcmod.zip"
(cd "$here/package" && zip -qrX "$out/google_tag.fcmod.zip" . -x '*.DS_Store')
(cd "$out" && sha256sum google_tag.fcmod.zip > google_tag.fcmod.zip.sha256)
echo "$out/google_tag.fcmod.zip"
