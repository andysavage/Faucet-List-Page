# faucetlist.org — agent guide

Shared rules: `../../AGENTS.md` (house-wide) and `../AGENTS.md` (DirectSponsor network). Read both
first. Anything below takes precedence over them.

## Index

| Section | Use it for |
|---|---|
| **Brief** | What the site is |
| **Current** | Live state as of 2026-12-13 |
| **Data** | Paths, files, where the analytics live |
| **Rules** | Cloud-sync safety, what a deploy must never touch |
| **Ads** | The two ad files, and the deep dive in `docs/` |
| **Open Graph** | The self-hosted share image and how to regenerate it |
| **Timers** | Why notifications and display are separate loops |
| **Deploy** | The one deploy script and what it excludes |
| **Known limitations** | Recorded, not bugs to rediscover |
| **Archive** | What was removed, and where it went |

## Brief

A cryptocurrency faucet tracker: users list faucets, run claim timers, and get a notification when
one is ready. Live at **faucetlist.org**. Guests are pure `localStorage`; signing in adds optional
cloud sync through the network's shared JWT auth. PHP and vanilla JS, no framework, no build step —
part of the DirectSponsor network, but its own deploy path (DirectAdmin, not `deploy.sh`).

## Current (2026-12-13)

| Thing | State |
|---|---|
| Live URL | `https://faucetlist.org` |
| Server | DirectAdmin, `directadmin-de.kxe.io:10500`; SSH alias `faucetlist-directadmin`, per-machine keys (`~/.ssh/hp3`, hp4) per `../../security/SECURITY.md` §5. Panel login: `pass sites/directadmin-de.kxe.io/faucetlist` |
| Web root | `/home/faucetlist/domains/faucetlist.org/public_html/` |
| Data dir | `/home/faucetlist/domains/faucetlist.org/data/` — **outside** the web root, server-managed |
| Auth | JWT from auth.directsponsor.org; session in `localStorage` as `auth_session`; optional (guest mode is complete) |
| Analytics | server-side log parse → `public_html/data/analytics/report-YYYY-MM-DD.json`, daily cron. The pipeline lives in `../web-analytics/` |
| Analytics token | `/home/faucetlist/.analytics-token` (server-only, mode 600); master copy `pass secrets/faucetlist-analytics-token`. Rotation: `../../security/SECURITY.md` §5 |
| Backups | daily 05:45 UTC, pulled by the hub: `data/` + `public_html/media/` tarred by `../../backup-system/backup-faucetlist-data.sh` |
| Repo | git, `github.com/andysavage/Faucet-List-Page`, `main` only; its homepage field is `https://faucetlist.org` |
| Hosting | DirectAdmin only. GitHub holds the source and nothing else: GitHub Pages is off, so there is no `github.io` copy and no managed Pages workflow |

## Data

| Path | What it is |
|---|---|
| `site/` | Web root: `index.php` (main app + server-side ad rotation), `ptc.html` (minimal PTC landing), `demo.html` (preset timers), `about.html`, `guide.html`, `stats.html`, `admin-ads.html`, `analytics.php`, `logger.php`, `refresh.php`, `css/site.css`, `js/` (`auth.js`, `banner.js`, `darkmode.js`), `favicons/`, `media/` (server-only) |
| `site/api/` | `faucet-sync.php`, `get-banner-ads.php`, `save-banner-ad.php`, `delete-banner-ad.php`, `upload-banner.php`, `auth-helper.php`, `check-ads.php`, `user-stats.php`, `where-is-my-data.php` |
| `data/` | Locally only `data/faucetlist/test_sync.json` (a sync test fixture); everything else is gitignored. The real ad files and user JSON are **server-only** — view with `ssh faucetlist-directadmin 'cat ~/domains/faucetlist.org/data/ads.txt'`. Dated working copies go in `../ad-system/snapshots/` |
| `deploy-to-directadmin.sh` | The deploy (rsync over SSH) |
| `docs/` | `ads.md` (ad system, adblocker naming), `open-graph.md` (share-image recipe), `stacksats-idea.md` (long-term idea, listed in `TODO.md`) |

`analytics.py` and its cron wrapper are **not** in this repo. They live in `../web-analytics/`
(`analytics.py`, `run-analytics-directadmin.sh`, deployed to `~/scripts/`; its `AGENTS.md`
§Deploying has the DirectAdmin steps). This site only hosts the JSON output and `analytics.php`.

## Rules

### Cloud sync safety — do not regress

1. **`FaucetStore.getFaucets()`:** if logged in and the cloud returns any result (even an empty
   array), use it and update `localStorage`. **Never upload `localStorage` to the cloud on load.**
2. **`faucet-sync.php` POST:** merges incoming faucets with the existing server data, keeping the
   higher (newer) `last_claim` per faucet ID. A stale client can never overwrite a newer server
   timestamp.

Guest faucets are preserved in `faucets_to_import` on login and offered through an explicit import
modal — never silently merged. A failed cloud fetch falls back to `localStorage` **read-only**.

### What a deploy must never touch

- `data/` and `site/media/` are excluded from rsync and are managed on the server. Never rsync,
  deploy into, or commit them (the repo holds only `test_sync.json`).
- Site files sync with `--delete`; that is correct and is why the excludes matter.
- User data is backed up daily by `../../backup-system/` — do not invent a second backup path here.

## Ads

Two server-side files: `data/ads.txt` (banner, one slot at the top) and `data/ads-floating.txt`
(the dismissible floating slot). `getRandomAd()` in `index.php` picks one per page load, so ads work
without JavaScript and without CORS. Ads are **home page only**, apart from the A-Ads verification
unit at the bottom of `about.html`. Admin: `/admin-ads.html` (login + admin privilege, via
`auth-helper.php`).

The full detail — ad file format, the admin workflow, ad-blocker naming rules, testing steps, and
the A-Ads iframe limitation — is in `docs/ads.md`. Network-wide conventions (uniform, not unified;
`media-map.md`) are in `../ad-system/AGENTS.md`.

## Open Graph

Every public page carries `og:`/`twitter:` tags — `index.php`, `about.html`, `demo.html`,
`ptc.html` and `guide.html` — pointing at a self-hosted `site/og-image.png` (1200×630), generated
once from a saved template and downloaded. Regenerating it is a URL with encoded values, saved over
the same file and redeployed: recipe and template IDs in `docs/open-graph.md`.

## Timers and the notification path

- **Real-time maths, not intervals.** Each faucet's state is its start time plus the initial time
  left; `timeleft = initialTimeLeft - elapsed` from `Date.now()`. That is why throttled background
  tabs still show the right countdown.
- **One animation loop for all timers** (`updateAllTimers()` via `requestAnimationFrame`), display
  updates throttled to once a second, seconds rounded to kill float noise.
- **Notifications are scheduled separately**, by `setTimeout` inside `progress()` at timer start.
  The rAF loop only paints; it is paused in background tabs, and the notification must not be.
  **Do not merge these two concerns again** — that was the original bug.

## Deploy

```bash
./deploy-to-directadmin.sh
```

rsync over SSH to `/home/faucetlist/domains/faucetlist.org/public_html/`, site files with
`--delete`, excluding `.git`, `node_modules`, `.DS_Store`, `media`, `data` and `surfvisits.txt`. It
runs a dry-run deletion check first and asks before deleting. It **never commits**: if `site/` has
uncommitted changes it lists them and asks (y/N, default no), and it pushes commits not yet on GitHub.
Until 2026-12-13 it ran `git add -A` + commit, which is how stale `data/` files got into git. Requires `rsync` on both ends; auth is
the SSH key, not a password. Do not hand-roll an rsync: the excludes are the safety.

## Common tasks

- **Test cloud sync:** add a faucet while logged in → DevTools shows `POST faucet-sync.php` → the
  JSON file appears in the server's `data/faucetlist/` → reload loads from server.
- **Reset the floating ad:** clear `faucetlist_floating_closed_ts` in `localStorage` (10-minute
  dismissal timer).
- **Test timer accuracy:** start a 5-minute timer, switch tabs or minimise for several minutes,
  return — the countdown must be right, and the 🔔 notification must have fired.
- **Ad changes:** `/admin-ads.html` (upload, add, edit, delete). Details in `docs/ads.md`.

Mobile: content column max 800px, centred; progress bars flex; timer shows "✓" at very small sizes.

## Known limitations

- **A-Ads "adaptive" iframes do not scale** — setting width, height or aspect-ratio blurs, crops or
  distorts them. Static image ads are fine. The adaptive unit at the bottom of `/about.html` is the
  **A-Ads verification copy — keep it**, or A-Ads stops serving almost at once (`docs/ads.md`). Consider own inventory when available.
- No ad impression or click analytics; the ad system only stores and rotates.
- API endpoints do not validate ad HTML (the admin is trusted).
- Floating ads are dismissed by a timer, with no frequency capping.
- Notifications only fire while the page is open.

## Archive

- **2026-12-13 — GitHub Pages turned off.** A leftover from before the DirectAdmin host: a
  legacy Pages build from `main` that published only the README through Jekyll (no PHP), at
  `andysavage.github.io/Faucet-List-Page/`. Its managed `pages build and deployment` workflow
  failed on pushes — the deploy job sat in `deployment_queued` and ended "Deployment failed, try
  again later", which is a GitHub-side fault, not the code. Nothing then pointed at it: no link in
  the repo, an empty homepage field, no DNS record. Pages is now disabled, and the repo's homepage
  field points at `https://faucetlist.org`. The managed workflow has no delete or disable in
  GitHub's API (404 and 422), so its 52 runs were deleted, which removes it from the Actions tab.
  Re-enabling Pages would start a fresh copy and a new managed workflow.
- **2026-12-13 — unused ad files deleted.** `ads-header-728x90.txt`, `ads-header-320x50.txt` and
  `ads-content-300x250.txt` in the server's `data/` held only placeholders (`example-advertiser*.com`,
  "Ad Space Available") and nothing read them — an unfinished copy of clickforcharity's named
  slots. Deleted; copies in `../ad-system/snapshots/faucetlist-2026-12-13/`. The four old GitHub
  branches were already gone; the local `old/june-sync-fix` was deleted (its one unique idea is in
  `TODO.md`). Same day: the priority star and edit button were found already built, so their
  to-dos and `docs/priority-feature.md` went; the browser extension idea was dropped (the page's
  own notifications are enough).
- **2026-12-13 — loose root notes removed.** `DEPLOYMENT.md`, `MANUAL_DEPLOYMENT.md`,
  `IMPLEMENTATION_PLAN.md`, `ANALYTICS_PROGRESS.md`, `overview.md`, `aa-notes.txt` (empty),
  `landing-page.html` (a SatoshiHost page), `run-analytics.sh` (identical to
  `../web-analytics/run-analytics-directadmin.sh`) and old screenshots: stale or duplicated by this
  file, README or web-analytics. `ANALYTICS_PROGRESS.md` said AWStats replaced the custom analytics
  — false, the Python cron runs daily. Open items went to `TODO.md`; the two idea files went to
  `docs/`. Source images for the guide page moved out of git to `~/backups/faucetlist.org/source-images/`.
- **2026-12-13 — leaked panel password.** `SSH_KEY_SETUP.md` and `SSH_KEY_TO_PASTE.txt` held the
  live DirectAdmin password for `faucetlist`, public on GitHub since 2026-02-09. Password changed
  (verified: new works, old refused), files deleted; the dead value stays in git history. The old
  `ssh-rsa faucetlist@directadmin-de.kxe.io` key (no known machine held it) was removed from the
  server's `authorized_keys`; backup `authorized_keys.bak-rsa-20261213`.

- **2026-12-13 — local ad files removed from git.** `data/ads*.txt` were tracked but last updated by
  an auto-commit on 2026-02-09; they held placeholder banners while the server had the real ads.
  Removed and gitignored. A snapshot of the live files is in
  `../ad-system/snapshots/faucetlist-2026-12-13/`; the daily backup keeps the history.

- **2026-11-29 — rewritten to the house structure.** The `WARP (warp.dev)` header was an artefact of
  another tool; replaced by the pointer line. The two timer sections said the same thing and were
  merged. Deep detail moved to `docs/`: the ad system and ad-blocker naming (`docs/ads.md`), the
  Open Graph template and regeneration recipe (`docs/open-graph.md`). Summaries and the rules stay
  here.
- **2026-11-29 — three false or stale facts corrected.** `analytics.py` was described as living at
  the repo root and being deployed to `~/scripts/`; it lives in `../web-analytics/`. "No backup
  system for user data files (manual backup needed)" was false — the daily hub job in
  `../../backup-system/` covers `data/` and `media/`. The Open Graph page list omitted `guide.html`,
  which carries the tags.
- **2026-11-29 — flagged, not fixed:** the three named-slot ad files in `data/` that nothing reads
  (deleted 2026-12-13), and the folder's overlapping notes (`DEPLOYMENT.md`, `MANUAL_DEPLOYMENT.md`,
  `IMPLEMENTATION_PLAN.md`, `ANALYTICS_PROGRESS.md`, three `SSH_KEY_*` files).
  Consolidating those is a separate pass — **done 2026-12-13** (entry above). **2026-11-30:** `TODO!!!!….txt` became `TODO.md`, which is
  now the folder's list.

*Last updated: 2026-12-13*
