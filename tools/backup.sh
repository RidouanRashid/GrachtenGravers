#!/bin/sh
# Wekelijkse back-up van de database (TO hoofdstuk 6).
# Cron, elke zondag 03:00:  0 3 * * 0 /pad/naar/tools/backup.sh
# Inloggegevens staan in ~/.my.cnf ([mysqldump] user=... password=...), niet in dit script.
set -e
MAP="$HOME/backups"
mkdir -p "$MAP"
mysqldump --single-transaction --no-tablespaces oudegracht | gzip > "$MAP/oudegracht-$(date +%F).sql.gz"
# Bewaar 12 weken
find "$MAP" -name 'oudegracht-*.sql.gz' -mtime +84 -delete
