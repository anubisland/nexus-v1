<!-- SPDX-License-Identifier: AGPL-3.0-or-later -->
# Anubisland platform — master plan

**Product:** an Arabic-first time-banking platform for local communities and local
charities (جمعيات خيرية محلية). Languages: **Arabic (default) and English only.**
**Hosting:** elwazir.org, self-hosted; Ammar deploys it from
[HANDOFF_ELWAZIR.md](HANDOFF_ELWAZIR.md).

This file is the single source of truth for what gets done, and in what order. Work
follows it top to bottom. A task is done only when it is verified (CI green, or
checked in the running app) and committed.

Status: ✅ done · 🔄 in progress · ⏳ next · 🟡 default chosen (owner can override)

---

## Phase 1 — Run it and cut it loose from upstream
| # | Task | Status |
|---|---|---|
| 1.1 | Runs locally on Docker; seed data fixed | ✅ |
| 1.2 | Remove upstream domains/servers (CORS, redirects, emails, CI, CLAUDE.md) | ✅ |
| 1.3 | Handoff document and `.env.production.example` for elwazir.org | ✅ |
| 1.4 | CI fully working: full test suite (3,720 tests), workflows, i18n gates | ✅ |
| 1.5 | Security: PHP deps 0 vulnerabilities; production npm deps 0 | ✅ |
| 1.6 | Project moved out of OneDrive to `C:\dev\anubisland-nexus` | ✅ |
| 1.7 | CI green on the latest commit | ✅ |

## Phase 2 — Arabic product for local charities
| # | Task | Status |
|---|---|---|
| 2.1 | Only Arabic and English; Arabic is the default; other 9 languages removed | ✅ |
| 2.2 | Translate all user-facing Arabic UI (~7,800 strings still English; the admin panel stays English by design) | ✅ |
| 2.3 | 🟡 Default module set for a local charity: **on** = feed, listings, wallet, messages, members, events, groups, volunteering, organisations, blog, help; **off** = federation, marketplace/payments, jobs, ideation, gamification, AI chat, paid message translation | ✅ |
| 2.4 | Arabic demo community with realistic Arabic sample data (replaces lorem ipsum) | ✅ |
| 2.5 | RTL / visual check of the main screens in Arabic (home, sign-up, listings, wallet, messages, events) and fix layout bugs | ✅ |
| 2.6 | Translate Arabic emails and notifications (PHP `lang/ar`) | ✅ |

## Phase 3 — Quality before launch
| # | Task | Status |
|---|---|---|
| 3.1 | Upgrade vitest (closes the last critical dev-tool vulnerability) | ✅ |
| 3.2 | 🟡 User deletion: anonymise the user, keep transaction and audit records (no cascade-delete of financial history) | ✅ |
| 3.3 | Tests for the critical paths: sign-up, login, wallet transfer, exchange approval (found and fixed: logged-out refresh tokens still worked; fractional transfers created credits) | ✅ |
| 3.6 | Fractional hours: balances/amounts are DECIMAL(10,2), so 0.5h exchanges work. The review also fixed: community fund (every operation failed), group exchanges (could never be started or paid), hours changed after confirmation, volunteer hours payable twice, job offers creating credits | ✅ |
| 3.7 | CI runs the PHP test suite (it ran zero tests before) and all PHP tests pass | ✅ |
| 3.8 | Fix remaining bugs found by the test repair: match preferences save, poll ranking, cross-tenant lookups (help feedback, resend verification, newsletter unsubscribe), group join error mapping; resend-verification per-email cooldown + queued send (no account enumeration) | ✅ |
| 3.4 | Independent security review of everything changed since the fork (no >=80% findings; 3 hardening follow-ups applied) | ✅ |
| 3.5 | Update the handoff document with everything above | ✅ |
| 3.9 | Event emails and reminders use the community's timezone and the reader's language | ✅ |
| 3.10 | Volunteer hours an organisation could not afford are paid automatically when its wallet is topped up | ✅ |
| 3.11 | One command (`platform:install`) creates the first community and administrator; communities open at `app.elwazir.org/<slug>` | ✅ |
| 3.12 | Members must be 18 or older (decided 2026-12-24): sign-up requires confirming it, younger birth dates are refused, guardian consent removed (its empty table stays) | ✅ |

## Phase 4 — Launch
| # | Task | Status |
|---|---|---|
| 4.1 | Ammar deploys to elwazir.org following the handoff (server, DNS, TLS, `.env`) | ⏳ Ammar |
| 4.2 | Set GitHub variables `E2E_BASE_URL` / `PROD_API_URL`; run E2E against the site | ⏳ after 4.1 |
| 4.3 | Smoke-test the live site: sign-up email, login, listing, transfer | ⏳ after 4.1 |
| 4.4 | Create the first real charity community and its admin account | ⏳ after 4.1 |

---

## Decisions log
| Date | Decision |
|---|---|
| 2026-12-21 | Target: local communities and local charities, Arabic-first |
| 2026-12-21 | Languages: Arabic + English only |
| 2026-12-21 | Hosting: elwazir.org (Ammar) |
| 2026-12-22 | Self-service tenant provisioning API stays disabled (routes never existed upstream); communities are created from the super-admin panel |
| 2026-12-22 | Removed dead `Enterprise\PermissionService` (unused, half-ported, crashed on use) |
