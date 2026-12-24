<!-- Copyright (c) 2024-2026 Jasper Ford and anubisland contributors -->
<!-- SPDX-License-Identifier: AGPL-3.0-or-later -->
# Handoff: self-hosting Anubisland (NEXUS fork) on elwazir.org

**For:** Ammar and the agents working with them
**Written:** 2026-12-20 · **Updated:** 2026-12-22 (see docs/PLAN.md for the full task list)
**Repo:** https://github.com/anubisland/nexus-v1 (PUBLIC — never commit secrets)

> **ملخص بالعربي:** المنصة شغّالة محليًا على Docker، والكود اتفصل عن دومينات
> وسيرفرات المشروع الأصلي (project-nexus.ie). المطلوب منك: سيرفر Linux عليه
> Docker، دومينين `app.elwazir.org` و`api.elwazir.org`، ملف `.env` من
> `.env.production.example`، وبعدين تتبع الخطوات في القسم 5 بالترتيب.
> **أهم تحذير:** أول تشغيل لقاعدة البيانات لازم يتعمل يدويًا (القسم 5.4)، و
> `artisan migrate` لوحده هيفشل على صورة الإنتاج.

---

## 1. What this is

A multi-tenant **community time-banking platform**: members trade services and
are paid in hours instead of money (1 hour of help = 1 credit, whatever the
service). One install hosts many communities ("tenants"), each with its own
members, branding, language and enabled features.

- **Users:** ordinary community members (no technical skills), community
  admins/brokers who approve exchanges, and us as platform super-admins.
- **Origin:** AGPL-3.0 fork of `jasperfordesq-ai/nexus-v1`, forked 2026-04-30 at
  `28421e5` (see `BASELINE.md`, `CHANGES.md`). The upstream ran it in production
  in Ireland; the code is mature. Our fork has done branding, compliance and the
  hosting preparation described here — no new product features yet.
- **AGPL obligation:** anything we run for users must have its source published.
  The repo is public, which satisfies this as long as we deploy from it.

Stack: Laravel 12 / PHP 8.2 API · React 18 + TypeScript + HeroUI SPA ·
MariaDB 10.11 · Redis 7 · Meilisearch · Docker Compose.

## 2. State at handoff

| Item | Status |
|---|---|
| Local dev stack (`compose.yml`) | ✅ Running and verified on Windows/Docker Desktop: API 200, frontend renders `/hour-timebank` with seeded data |
| Seed data (`php artisan db:seed`) | ✅ Fixed in `a96c79898` (seeder/factory used stale column names) |
| Upstream domains in CORS / redirect allowlists | ✅ Removed — now env-driven (security fix, see §7) |
| Data sent to upstream | ✅ Fixed: billing upgrade emails (with tenant/user email) went to the upstream author; APK self-update pointed at upstream; new tenants got `*.project-nexus.ie` domains |
| Upstream URL fallbacks in code paths | ⚠️ Token-bearing ones fixed (password reset, invites, OAuth, TenantContext, UrlHelper, sanctum, mail config); ~25 lesser fallbacks remain, see §8 |
| `compose.prod.yml` URLs | ✅ Env-driven; refuses to start if `APP_URL`, `FRONTEND_URL`, `SITE_URL`, `ALLOWED_HOSTS`, `CORS_ALLOWED_ORIGINS` or `VITE_API_BASE` is missing |
| CI workflows pointing at upstream | ✅ Now read repo variables (§6) |
| Production deploy on elwazir.org | ❌ Not started — this handoff |
| Deploy/backup scripts in `scripts/` | ❌ Still hardcode upstream SSH host/paths — do not run as-is (§8) |
| Real tenant + super-admin bootstrap | ✅ One command, see §5.6 |
| Product: Arabic-first for local charities | ✅ Arabic default (RTL) + English only; ~11,500 UI/email strings translated; charity feature set (federation, marketplace, jobs, ideation, gamification, AI chat off by default — admins can enable per tenant) |
| Demo data | ✅ `php artisan db:seed` creates an Arabic demo community (slug `hour-timebank`) — staging only |
| CI | ✅ Runs the full React suite (~3,700 tests) and, for the first time, the PHP suite (~7,370 tests); upstream CI had been running zero PHP tests |
| Security fixes since the fork | ✅ ~40 real bugs fixed and independently reviewed — highlights in §9 |
| Dependency vulnerabilities | ✅ PHP 0; production npm 0; remaining dev-only advisories documented in PLAN.md 3.1 |

## 3. Architecture on the server

```
Internet ─► reverse proxy (Apache/nginx/Caddy on the host, TLS)
             ├─ app.elwazir.org  ─► 127.0.0.1:3000  nexus-react-prod  (static SPA)
             ├─ api.elwazir.org  ─► 127.0.0.1:8090  nexus-php-app     (Laravel/Apache)
             └─ (optional) marketing site ─► 127.0.0.1:3003 nexus-sales-site
            internal docker network only:
               nexus-php-db (MariaDB) · nexus-php-redis · nexus-meilisearch · nexus-php-queue
```

The SPA calls the API at `VITE_API_BASE`, which is **baked into the frontend
image at build time** — changing it means rebuilding `frontend`.

Tenants are addressed by path (`https://app.elwazir.org/<tenant-slug>/...`) or
by a custom domain stored on the tenant row.

## 4. Server requirements

- Linux x86_64 with Docker Engine 24+ and the Compose plugin.
- **≥ 4 GB RAM** (MariaDB is tuned for a 1 GB buffer pool; PHP container is
  limited to 2 GB), 2+ vCPU, 30 GB disk.
- Ports 80/443 open to the internet; 3000/8090/3003 bound to localhost only
  (put a firewall in front — compose publishes them on all interfaces).
- DNS: `A` records for `app.elwazir.org` and `api.elwazir.org` → the server.
- Outbound SMTP access (or an email API) for sign-up and password reset.

## 5. First deployment — step by step

Run everything on the server, in the repo checkout (e.g. `/opt/anubisland`).

### 5.1 Clone
```bash
git clone https://github.com/anubisland/nexus-v1.git /opt/anubisland
cd /opt/anubisland
```

### 5.2 Environment
```bash
cp .env.production.example .env
chmod 600 .env
```
Fill every `REQUIRED` value. Generate secrets with the `openssl` commands in
the file comments. `APP_KEY` can be generated after the first build (5.3).
Do **not** paste secrets into chat, issues, commit messages or agent settings.

### 5.3 Build
```bash
docker compose -f compose.prod.yml build --no-cache
docker compose -f compose.prod.yml run --rm app php artisan key:generate --show
# put the output into APP_KEY in .env
```

### 5.4 Initialise the database (manual — important)
`Dockerfile.prod` has **no mysql client**, so `php artisan migrate` on an
empty database fails when Laravel tries to load `database/schema/mysql-schema.sql`.
Load the schema through the DB container first:

```bash
docker compose -f compose.prod.yml up -d db redis meilisearch
# wait until healthy:  docker compose -f compose.prod.yml ps
docker exec -i nexus-php-db sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" "$MARIADB_DATABASE"' \
  < database/schema/mysql-schema.sql
```
The dump includes the `laravel_migrations` rows, so the next step only runs
migrations newer than the dump.

### 5.5 Start and migrate
```bash
docker compose -f compose.prod.yml up -d
docker exec nexus-php-app php artisan migrate --force
```
`Dockerfile.prod` runs `config:cache`, `route:cache` and `event:cache` at
startup and **exits on failure** — if the app container crash-loops, read
`docker logs nexus-php-app` first; it is almost always a missing `.env` key.

### 5.6 First community and administrator
A fresh schema has no tenants and no users. Create them once, in a terminal:

```bash
docker exec -it nexus-php-app php artisan platform:install
```

It asks for the community's name, its address (`amal` → `app.elwazir.org/amal`),
its timezone, the administrator's name and email, and a password (typed hidden;
never pass it on the command line). It creates the platform tenant (id 1), the
community and a platform super-admin, or nothing at all if something is wrong,
and refuses to run again once an administrator exists.

Sign in at `https://app.elwazir.org/<slug>/login` and turn on two-factor
authentication. Further communities are created from `/super-admin`.

New communities ask every new member to verify their email **and** wait for an
administrator's approval, so outgoing mail must work before the first sign-up.
Change this under Admin → Settings (open, invite only or closed; approval; email
verification). Members that staff add or import can sign in straight away. If
approval is switched on later, members who joined without it need approving.

`php artisan db:seed` creates fake demo data: staging only, never production.

### 5.7 Reverse proxy and TLS
Point the vhosts at the localhost ports in §3 and issue certificates
(Let's Encrypt / certbot, or Caddy automatically). Forward `Host`,
`X-Forwarded-For` and `X-Forwarded-Proto`. Minimal Apache example:
```apache
<VirtualHost *:443>
  ServerName api.elwazir.org
  ProxyPreserveHost On
  RequestHeader set X-Forwarded-Proto "https"
  ProxyPass        / http://127.0.0.1:8090/
  ProxyPassReverse / http://127.0.0.1:8090/
  # SSLEngine on + certificate lines from certbot
</VirtualHost>
```
Same shape for `app.elwazir.org` → `127.0.0.1:3000`. If real-time (Pusher) or
websockets are enabled later, allow upgrade headers.

### 5.8 Verify (do not skip)
```bash
curl -fsS https://api.elwazir.org/health.php
curl -fsS https://api.elwazir.org/api/v2/tenants       # lists active tenants
curl -fsSI https://app.elwazir.org/<tenant-slug>        # 200
```
Then in a browser: open the tenant, register a user, confirm the verification
email arrives **and its links point at app.elwazir.org** (a localhost link means
`FRONTEND_URL` is not set — see §7), log in, create a listing.

### 5.9 Scheduler and queue
`nexus-php-queue` runs queued jobs. Scheduled jobs (`php artisan schedule:run`)
need a host cron entry every minute, e.g.
`* * * * * docker exec nexus-php-app php artisan schedule:run >/dev/null 2>&1`.
Confirm against `routes/console.php` / `app/Console/Kernel.php`.

### 5.10 Backups
Set up a nightly `mariadb-dump` from `nexus-php-db` plus a copy of the
`nexus-php-uploads` volume, stored off the server. The upstream backup scripts
in `scripts/` target their Azure host and must be adapted first.

## 6. GitHub repository settings to add

Repo → Settings → Secrets and variables → Actions → **Variables**:

| Variable | Value | Used by |
|---|---|---|
| `PROD_API_URL` | `https://api.elwazir.org` | lighthouse, mobile-ci, mobile-eas-build |
| `E2E_BASE_URL` | `https://app.elwazir.org` (or a staging URL) | e2e-tests (defaults to localhost, so it fails until set) |
| `PROD_VERSION_URL` | `https://api.elwazir.org/version.php` | deploy-drift-watchdog (manual only now; re-add a schedule once live) |

`mobile-eas-build` has **no fallback** on purpose: an app build must never ship
pointing at the wrong API. Do not run it until `PROD_API_URL` is set.

The repo is public, so Actions minutes are free; cost is not a constraint here.

## 7. Configuration that is now mandatory (security)

Before this handoff the upstream's domains (`project-nexus.ie`,
`hour-timebank.ie`, `nexuscivic.ie`, `timebank.global`) were **built-in trusted
CORS origins and redirect hosts**, so pages on those domains could make
credentialed API calls against our users. They were removed from
`config/cors.php`, `app/Core/CorsHelper.php`, `app/Helpers/CorsHelper.php` and
`app/Helpers/UrlHelper.php`. Consequences:

- `CORS_ALLOWED_ORIGINS` / `ALLOWED_ORIGINS` **must** list `https://app.elwazir.org`
  or the SPA cannot call the API. List exact origins only — `CorsHelper` also
  trusts every subdomain of a listed host, so never list the bare apex.
- `ALLOWED_HOSTS` must list our hosts or post-login redirects are refused.
- `FRONTEND_URL` / `SITE_URL` / `APP_URL` must be set: the last-resort fallback
  is now `http://localhost:5173` instead of the upstream site, so a missing
  value shows up as broken localhost links rather than silently sending users
  to someone else's server.
- `WEBAUTHN_RP_ID=elwazir.org` for passkeys; `SANCTUM_STATEFUL_DOMAINS=app.elwazir.org`.
- `STRIPE_IDENTITY_SECRET_KEY` (only if you offer the "ID verified" badge): a **restricted** Stripe key that can write Identity sessions and read their sensitive results, limited to the server's IP. With a normal key the check cannot read the birth date and nobody passes. Veriff, Jumio, Onfido and iDenfy do not return the document's details yet, so results from them are refused.
- `ADMIN_EMAIL` receives billing-upgrade requests; if unset they are logged, not sent.
- `TENANT_BASE_DOMAIN`: suffix for self-service tenant subdomains. Leave **empty** until wildcard DNS is in place — every `tenants.domain` value is trusted for CORS and redirects.
- `APP_UPDATE_URL`: Android APK self-update; empty = no update offered.
- **Subdomain trust:** CORS and redirect checks accept any subdomain of a listed host. Never add wildcard DNS for `*.app.elwazir.org` / `*.api.elwazir.org` pointing at third-party or user-content hosting, and remove dangling CNAMEs — otherwise that subdomain can make credentialed API calls.
- Localhost origins are still built in (inherited behaviour). Harmless on a
  server, but can be removed for production hardening.

## 8. Remaining upstream references (follow-up work)

Find them with:
```bash
git grep -nE 'project-nexus\.ie|20\.224\.171\.253|project-nexus\.pem|/opt/nexus-php' -- app config routes httpdocs scripts react-frontend/src sales-site
```
At handoff: ~35 files in `app/`, ~32 in `react-frontend/src`, 28 in `scripts/`,
3 in `httpdocs/`, 3 in `sales-site/`. Most in `app/` are `env('X', 'https://app.project-nexus.ie')`
style **fallbacks** — harmless once `.env` is complete, but should be replaced
with config values. Notable ones:
- `app/Core/Mailer.php` — SMTP EHLO fallback host.
- Link fallbacks still defaulting upstream: `SitemapService`, `BlogService`, `VolunteerCertificateService`, `VolunteerCheckInService`, `MarketplacePaymentService`, `StripeSubscriptionService`, `TenantProvisioningMailer`, `Mail/AppreciationReceived`, `Mail/VereinCrossInvitationReceived`, `JobFeedController`, `AdminEmailController`, `AdminConfigController`. Harmless while `.env` is complete; replace with `TenantContext::getFrontendUrl()` or config.
- CI: `e2e-tests.yml` / `lighthouse.yml` fall back to localhost when variables are unset and will fail or audit an API-less build — add a guard step or set the variables (§6).
- `scripts/safe-deploy.sh`, `maintenance.sh`, `backup-production-db.sh`,
  `migrate-production.sh`, `purge-cloudflare-cache.sh` — upstream SSH host,
  `/opt/nexus-php` and Cloudflare assumptions. **Do not run unmodified.**
- `react-frontend/src` — mostly SEO/meta and legal-page text mentioning the upstream brand.
- `CLAUDE.md` (root) still describes the **upstream's** Azure server, SSH key
  and deploy commands. Agents read it automatically: rewrite those sections for
  elwazir.org before letting agents deploy, or they will target the wrong host.

## 9. Known issues worth knowing

- **MariaDB client TLS:** new MariaDB clients demand TLS; the dev `Dockerfile`
  now writes `skip-ssl` for the client (internal network only). Prod image has no
  client at all (see 5.4).
- **First frontend load is slow in dev** (Vite optimises deps; ~30–60 s on Windows).
- **Root URL without a tenant** (`/`) spins forever when no master tenant exists —
  use `/<tenant-slug>`.
- **User deletion** now *anonymises* (status `deleted`, PII scrubbed, all
  credentials and social-login links revoked) and keeps financial/audit history.
- **Fractional hours work** (up to 2 decimals). Balances are `DECIMAL(10,2)`; any
  new code that moves credits must debit and credit the same rounded value.
  Federation partners still exchange whole hours only.
- **Set each community's timezone** (admin → system config, `timezone`, e.g.
  `Africa/Cairo`). Event emails use it; without it they show UTC and say so. The
  website itself converts to the visitor's own timezone.
- **Credit Commons partners are read-only** (`config/credit_commons.php`). Before
  enabling writes, build per-payment approval by the paying member and tie each
  entry to the partner that created it.
- **Volunteer hours an organisation cannot afford** are paid automatically, oldest
  first, when its wallet is topped up (deposit or admin adjustment, auto-pay on).
- **Migrations to expect on first deploy:** `users.status` gains `deleted`;
  `notification_queue.tenant_id` is added (it was missing from the schema dump,
  so notifications failed on fresh installs); `users.balance` and
  `transactions.amount` become DECIMAL and `transactions.transaction_type` becomes
  VARCHAR(30). All are guarded/idempotent. On a database that already has data, run
  them in maintenance mode: the ALTERs lock `users` and `transactions`.
- **Event discovery is disabled** (`bootstrap/app.php`): every listener must be
  registered in `EventServiceProvider::$listen`. Discovery had been registering
  each listener a second time, so every event fired twice (duplicate emails).
- **Rate limiting** requires APCu to be *enabled* (`apc.enable_cli` for workers)
  or it falls back to the file store — previously it silently did nothing in CLI.
- **Self-service community provisioning API is not exposed** (routes never
  existed upstream). Create communities from the super-admin panel.
- **Technical debt:** 123 suppressed PHPStan errors; two coexisting migration
  systems; ~25 low-risk upstream URL fallbacks (§8).
- **Translations are machine-generated** (Arabic included); get a native
  speaker to review the main screens and emails before launch.

## 10. Rules for agents working on this repo

- The org standards in `anubisland/internal-standards` apply (small modules,
  security changes reviewed by a *different* agent, no secrets in repo or in
  Claude settings files, CI cost rules).
- Never deploy, push to a backup remote, or touch production without an explicit
  human instruction.
- Credentials live in the server's `.env` (mode 600) or a secret manager, read at
  call time. Never inline a token in a command you ask to be approved.
- Verify from the system of record before reporting done: curl the endpoint,
  read the log, open the page.
