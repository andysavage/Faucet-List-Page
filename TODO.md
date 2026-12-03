# faucetlist.org — to do

Pending work for this folder. `AGENTS.md` points here.

- **Ads on the guide page for new visitors** — the guide page still shows an ad when a new user
  arrives. Idea from Andy (2026-11-30): only the home page, or suppress ads for the first ~30
  seconds of a visit. Needs a decision before it becomes work.

## Housekeeping, found in the 2026-11-29 docs pass

- **Three named-slot ad files in `data/` that nothing reads** — `ads-header-728x90.txt`,
  `ads-header-320x50.txt`, `ads-content-300x250.txt`. Every reader (`index.php`,
  `get-banner-ads.php`, `save/delete-banner-ad.php`, `check-ads.php`) uses `ads.txt` and
  `ads-floating.txt` only. Finish the move to named slots or delete them — but they are
  server-managed data, so compare with the live copies first.
- **The folder's notes overlap** — `DEPLOYMENT.md`, `MANUAL_DEPLOYMENT.md`,
  `IMPLEMENTATION_PLAN.md`, `ANALYTICS_PROGRESS.md`, `SSH_KEY_SETUP.md`,
  `SSH_KEY_FORMATS_FOR_TICKET.md`. Consolidate into `README.md` + `AGENTS.md` in a separate pass.

---

Moved from `TODO!!!!….txt` on 2026-11-30 (that was the whole file).
