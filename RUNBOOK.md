# Finance Agent RUNBOOK (handoff-ready)

## Accounts & Legal
- Brokerage (custodian): ______________________  Acct ####-####
- Bank (cash sweep): __________________________
- Trusted contact: ____________________________
- POA / LTA on file for: ______________________
- Revocable trust titled?  Yes/No   Successor Trustee: ___________
- CPA: ____________  Attorney: ____________

## Policy
- Target allocation: Cash __% | Bonds __% | US __% | Intl __%
- Drift band: ±3%
- Cash buffer: 18–24 months of withdrawals
- TLH threshold: $1,000/position
- LLM monthly cost cap: $25 (LLM_MONTHLY_COST_CENTS_CAP=2500)

## Infrastructure
- Host/IP: ____________________
- SSH user: deploy
- Repo: _______________________
- Docker: `docker compose up -d`
- Migrations: `docker compose exec app php artisan migrate --force`
- Scheduler: container `scheduler` (schedule:work)
- Worker: container `worker` (queue:work)

## Secrets (.env in 1Password/Bitwarden)
- DB_*, OPENAI_API_KEY, ALPHAVANTAGE_KEY
- PLAID_CLIENT_ID / PLAID_SECRET
- SMTP creds
- RESTIC_REPOSITORY / RESTIC_PASSWORD / B2 or S3 keys

## Routine Ops
- Health: GET https://your-domain.com/healthz
- Trigger schedule once: `docker compose exec app php artisan schedule:run`
- Logs: `docker compose logs -f app` (or web/worker/scheduler)
- Update: `git pull && docker compose build && docker compose up -d`

## Backups
- Hourly pg_dump to /backups and restic push (B2/S3)
- Verify: `restic snapshots` then `restic restore latest --target /tmp/restore`
- DB restore (example): `gunzip -c db_TIMESTAMP.sql.gz | psql ...`

## What to do when…
- Prices API down → app uses cached prices; continue.
- OpenAI quota hit → reports degrade to rules-only; raise cap or wait.
- Plaid link broken → Settings → Reconnect Brokerage.
- Recommendations look off → run backtest or check prices feed integrity.
