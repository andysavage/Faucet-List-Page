# faucetlist.org — the ad system

Detail moved out of `AGENTS.md` on 2026-11-29. Network-wide conventions are in
`../../ad-system/AGENTS.md`; this file is how the system works **on this site**.

## How rotation works

- Banner: `index.php` calls `getRandomAd('ads.txt')` server-side and prints one ad per page load.
- Floating: same, from `ads-floating.txt`; inline JS handles the close button with a 10-minute
  `localStorage` timer (`faucetlist_floating_closed_ts`).
- Server-side selection means ads work with JavaScript off and there is no CORS or fetch step.
- **Ads run on the home page only** (decided 2026-12-13). `guide.html`, `about.html` and `demo.html`
  are read once to learn the site; ads there only get in the way. The one exception is the A-Ads
  verification unit at the bottom of `about.html` (see below). `js/banner.js` (30 s new-visitor
  delay, close button, 15-minute hide) acts on `#top-slot`, which only `index.php` has.
- Files live **outside** the web root, at `/home/faucetlist/domains/faucetlist.org/data/`, so they
  are not publicly readable and are excluded from deploys.

## File format

- One ad per block, blocks separated by a line containing only `---`.
- Content is raw HTML — `<img>`, `<a>`, third-party `<script>` all allowed.
- The first line of a block may be `<!-- label: Name -->`; `admin-ads.html` shows it on hover so you
  can tell which ad rendered.
- Size limits are not enforced; keep images sensible (a 728×90 JPEG q50 is tens of KB).

## Admin workflow

1. `/admin-ads.html`, signed in with admin privileges (`auth-helper.php` → `requireAdmin()`).
2. Upload images: they land in `site/media/` on the server, which is excluded from `--delete`.
3. Add ad HTML using the uploaded image URL, or paste third-party script tags.
4. Edit or delete existing ads from the same page.
5. Saved to `data/ads.txt` or `data/ads-floating.txt` depending on type.

Endpoints: `get-banner-ads.php` (read), `save-banner-ad.php`, `delete-banner-ad.php`,
`upload-banner.php`, `check-ads.php` (diagnostics). `data/faucetlist/` holds user JSON and has
nothing to do with ads.

## Ad-blocker avoidance (the rules that actually matter)

- **Filenames:** no `728x90`, no `300x250`, no `banner`, `ad`, `advert`, `sponsor`, `promo`. Use
  `feature-green.png`, `partner1.jpg`.
- **Element IDs and classes:** neutral. Current: `top-slot` for the banner container,
  `float-notice` for the floating one.
- **Alt text:** `alt=""` on ad images. `alt="Advertisement"` is itself on filter lists, and a
  decorative image should be empty anyway.
- **Data file names** (`data/ads*.txt`) are read server-side only, so blockers never see them —
  their naming is for our clarity, not for stealth.
- Tooltip labels via `<!-- label: Name -->` are for the admin, not the visitor.

## Testing it

1. Deploy and load the page — a banner appears at the top.
2. Reload several times: a different ad should appear (random per load).
3. For the floating ad, clear `faucetlist_floating_closed_ts` in `localStorage` to reset dismissal.
4. `check-ads.php` reports what the server can see, useful when an ad file is missing or unreadable.

## Unused files (2026-11-29)

The server's `data/` also contains `ads-header-728x90.txt`, `ads-header-320x50.txt` and
`ads-content-300x250.txt`. Nothing in `site/` reads them: the only readers are `index.php`,
`get-banner-ads.php`, `save-banner-ad.php`, `delete-banner-ad.php` and `check-ads.php`, all of
which use `ads.txt` and `ads-floating.txt`. They look like a half-finished move to named slots
(the `clickforcharity.net` vocabulary). Treat them as data, not as live inventory; if the migration
is wanted, it is a code change plus a slot vocabulary decision in `../../ad-system/AGENTS.md`.

## A-Ads limitation

A-Ads "adaptive" iframes do not scale: setting width, height or aspect-ratio on the container or
the iframe produces blurring, cropping or wrong proportions. Static image ads are unaffected.

**A-Ads verification unit — do not remove.** A-Ads checks that its code is permanently on the site
and stops serving almost immediately if it can't find it. The home-page rotation is not enough: it
shows A-Ads on only some loads, and hides it for 30 s from new visitors. So `about.html` carries
the adaptive unit (2427210) permanently, at the bottom of the page in `#partner-wrap`, with a KEEP
comment. It is the only ad outside the home page. (Until 2026-12-13 it sat at the top of `about.html`
and `guide.html` in `#banner-wrap`, where `banner.js` couldn't find it — no delay, no close button.)
