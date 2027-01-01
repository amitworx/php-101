#!/usr/bin/env bash
# Run as root. "deploy" owns the code, and "shop" is the user of the PHP-FPM pool.
set -euo pipefail
app=${1:?Which folder?}

chown -R deploy:shop "$app"
find "$app" -type d -exec chmod 750 {} +   # the group may enter and read
find "$app" -type f -exec chmod 640 {} +   # the group may read, others nothing
chmod -R g+w "$app/var" "$app/uploads"     # only here may PHP write
chmod 750 "$app"/bin/*                     # commands can be run
