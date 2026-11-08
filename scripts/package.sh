#!/usr/bin/env bash
# Builds dist/resume-platform-<version>.tar.gz, the install bundle attached to
# each release. It holds what is needed to run the published Docker images.
#   scripts/package.sh 1.0.0
set -euo pipefail
cd "$(dirname "$0")/.."

version="${1:?usage: scripts/package.sh <version>}"
version="${version#v}"
name="resume-platform-$version"
stage="$(mktemp -d)"
trap 'rm -rf "$stage"' EXIT

mkdir -p "$stage/$name" dist
cp -R db docs "$stage/$name/"
cp docker-compose.yml .env.example install.sh LICENSE THIRD_PARTY_NOTICES.md README.md CHANGELOG.md "$stage/$name/"
sed -i.bak "s|^VERSION=.*|VERSION=$version|" "$stage/$name/.env.example"
rm -f "$stage/$name/.env.example.bak"

# The bundle has no sources, so the "build:" sections must not be used.
sed -i.bak '/^    build:$/,/^      target: .*$/d' "$stage/$name/docker-compose.yml"
rm -f "$stage/$name/docker-compose.yml.bak"

tar -czf "dist/$name.tar.gz" -C "$stage" "$name"
echo "dist/$name.tar.gz"
