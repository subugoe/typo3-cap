#!/usr/bin/env bash
set -euo pipefail

TAG="${1:-}"

if [[ -z "$TAG" ]]; then
    echo "Usage: ./release.sh v1.0.0"
    exit 1
fi

if [[ ! "$TAG" =~ ^v[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
    echo "Version must look like v1.0.0"
    exit 1
fi

VERSION="${TAG#v}"

cd "$(dirname "$0")"

# Ensure working tree is clean
if [[ -n "$(git status --porcelain)" ]]; then
    echo "Working tree is not clean."
    exit 1
fi

# Update metadata. composer.json is read by composer/Packagist, ext_emconf.php
# by the Extension Manager and TER - both must carry the same version.
sed -i "s/'version' => '[^']*'/'version' => '${VERSION}'/" ext_emconf.php
sed -i "s/\"version\": \"[^\"]*\"/\"version\": \"${VERSION}\"/" composer.json

git add ext_emconf.php composer.json
git commit -m "Release ${TAG}"

git tag -a "${TAG}" -m "Release ${TAG}"

git push origin main
git push origin "${TAG}"

echo "Released ${TAG}"