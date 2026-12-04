# Deploying ANNISTOCK (free): Render + Neon

The app runs on a **Render free web service** built from the `Dockerfile`
(FrankenPHP, PHP 8.2). The database is a **Neon free Postgres**.

| Piece | Where |
|---|---|
| Image | `Dockerfile` (assets built with Vite, `composer install --no-dev`) |
| Web server | `docker/Caddyfile`, listens on Render's `$PORT` |
| On every start | `docker/start.sh`: caches config/routes/views, `migrate --force`, `storage:link`, creates the admin if missing |
| Render settings | `render.yaml` (Blueprint) |

## Environment variables (Render → service → Environment)

| Key | Value |
|---|---|
| `APP_KEY` | `base64:...` from `php artisan key:generate --show` |
| `APP_URL` | `https://<service>.onrender.com` |
| `DB_URL` | Neon connection string, `postgresql://...neon.tech/neondb?sslmode=require` |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | the first admin account (created once) |

The rest (`APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=pgsql`,
`LOG_CHANNEL=stderr`, database sessions and cache) is set by `render.yaml`
and the `Dockerfile`.

## Redeploy

Push to `main`: Render rebuilds and restarts by itself. To redeploy without a
change: Render dashboard → the service → **Manual Deploy → Deploy latest commit**.
Logs: the service → **Logs**.

## Limits of the free tier

- **Sleeps after 15 minutes** without visits; the next visit takes about a minute to wake it.
- **Uploaded images are not kept.** The container disk is wiped on every restart
  and redeploy. Products and users then show the placeholder / initials instead of a
  broken image. Keeping uploads would need object storage (S3, Cloudflare R2).
- Neon's free compute pauses when idle too; the first query after a pause is a bit slower.
- 750 free instance hours a month on Render (enough for one always-on service).
- E-mail goes to the log (`MAIL_MAILER=log`), so password-reset mails are not sent.
