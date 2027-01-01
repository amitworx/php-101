#!/usr/bin/env bash
# Usage: release.sh <commit>
set -euo pipefail

base=${SHOP_BASE:-/var/www/shop}
release="$base/releases/${1:?Which commit?}"

mkdir -p "$release"
tar -xzf "$base/incoming/shop.tar.gz" -C "$release"

# Things that outlive a release
ln -sfn "$base/shared/.env.local" "$release/.env.local"
ln -sfn "$base/shared/uploads" "$release/uploads"

# Everything that can fail happens before visitors see anything
php "$release/bin/migrate.php"
php "$release/bin/warmup.php"

# The switch: mv replaces the link in one single step
ln -sfn "$release" "$base/current.new"
mv -T "$base/current.new" "$base/current"
${RELOAD_PHP:-sudo systemctl reload php8.5-fpm}

# Still alive? Otherwise, the caller should roll back
${HEALTH_CHECK:-curl --fail --silent --max-time 5 https://shop.example/health}

# Keep the five newest
ls -1dt "$base"/releases/*/ | tail -n +6 | xargs -r rm -rf
echo "Release $1 is live"
