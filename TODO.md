# faucetlist.org — to do

Pending work for this folder. `AGENTS.md` points here.

## Features

- **Priority star** — flag faucets (e.g. daily bonuses) so they jump to the top once ready, without
  changing countdown order. Spec: `docs/priority-feature.md`.
- **Edit a faucet** — name, URL and timer are add/delete only; an Edit button with delete inside it
  (from the old `IMPLEMENTATION_PLAN.md`, 2026-02).
- **"Stack Sats" section** — curated, tested ways to earn sats beyond faucets, on this domain;
  start with ~10 good entries. Idea: `docs/stacksats-idea.md`.
- **Browser extension** — notifications without the tab open. Long-standing idea, nothing built.

## Housekeeping, found in the 2026-11-29 docs pass

- **Three named-slot ad files in `data/` that nothing reads** — `ads-header-728x90.txt`,
  `ads-header-320x50.txt`, `ads-content-300x250.txt`. Every reader (`index.php`,
  `get-banner-ads.php`, `save/delete-banner-ad.php`, `check-ads.php`) uses `ads.txt` and
  `ads-floating.txt` only. Finish the move to named slots or delete them — but they are
  server-managed data, so compare with the live copies first.
- **Old remote branches on GitHub** — `feat/satoshihost-landing-page`,
  `feature-faucet-list-improvements`, `fix/final-restore-attempt`, `fix/restore-faucet-list`. Check
  nothing unmerged is wanted, then delete.

---

Moved from `TODO!!!!….txt` on 2026-11-30 (that was the whole file). The "notes overlap" item was
done on 2026-12-13 (see `AGENTS.md` §Archive).
