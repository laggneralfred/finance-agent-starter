#!/usr/bin/env bash
set -euo pipefail

while true; do
  TS=$(date +%Y%m%d_%H%M%S)
  DUMP=/backups/db_${TS}.sql.gz
  echo "[backup] pg_dump starting: $TS"
  PGPASSWORD="${DB_PASSWORD}" pg_dump -h "${DB_HOST:-db}" -U "${DB_USERNAME:-app}" -d "${DB_DATABASE:-app}" \
    --no-owner --format=plain | gzip > "$DUMP"

  echo "[backup] restic backup push"
  restic backup /backups --tag dbdump

  echo "[backup] restic forget+prune policy"
  restic forget --prune --keep-daily 14 --keep-weekly 8 --keep-monthly 12

  # Clean local cache
  find /backups -type f -name "*.sql.gz" -mtime +${RETENTION_DAYS:-14} -delete

  echo "[backup] verify latest snapshot (1% read)"
  restic check --read-data-subset=1% || true

  sleep 3600
done
